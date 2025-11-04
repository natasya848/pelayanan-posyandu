<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ChatHistoryModel;
use App\Services\OpenRouterService;
use CodeIgniter\HTTP\ResponseInterface;

class Chatbot extends BaseController
{
    protected $chatHistoryModel;
    protected $openRouterService;

    public function __construct()
    {
        $this->chatHistoryModel = new ChatHistoryModel();
        $this->openRouterService = new OpenRouterService();
    }

    public function index()
    {
        $userId = session()->get('id_user') ?? null;

        $chatHistory = $this->chatHistoryModel->getHistory($userId, 10);
        $chatHistory = array_reverse($chatHistory); 

        return view('masyarakat/chatbot', [
            'chatHistory' => $chatHistory
        ]);
    }

    public function sendMessage()
{
    $json = $this->request->getJSON();
    $message = $json->message ?? $this->request->getPost('message');
    $userId = session()->get('id_user') ?? null;

    if (!$message) {
        return $this->response->setJSON([
            'success' => false,
            'error' => 'Pesan tidak boleh kosong'
        ])->setStatusCode(400);
    }

    $this->chatHistoryModel->saveMessage($userId, 'user', $message);

    $history = $this->chatHistoryModel->getHistory($userId, 10);

    $messages = [];
    foreach ($history as $msg) {
        $role = $msg->role ?? ($msg['role'] ?? '');
        $content = $msg->message ?? ($msg['message'] ?? '');
        $messages[] = [
            'role' => $role,
            'content' => $content,
        ];
    }

    $context = '';
    if ($this->shouldIncludeServiceContext($message)) {
        $context = $this->getServiceContext();
    }

    $aiResponse = $this->openRouterService->sendMessage($message, $messages, $context);

    $this->chatHistoryModel->saveMessage($userId, 'assistant', $aiResponse);

    return $this->response->setJSON([
        'success' => true,
        'response' => $aiResponse
    ]);
}

    public function getHistory()
    {
        $userId = session()->get('id_user') ?? null;

        $chatHistory = $this->chatHistoryModel->getHistory($userId, 20);
        $chatHistory = array_reverse($chatHistory); 

        $formattedHistory = [];
        foreach ($chatHistory as $msg) {
            $formattedHistory[] = [
                'message' => $msg['message'],
                'sender' => $msg['role'] === 'user' ? 'user' : 'bot'
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'history' => $formattedHistory
        ]);
    }

    private function shouldIncludeServiceContext($message)
    {
        $keywords = ['jadwal', 'layanan', 'pelayanan', 'imunisasi', 'vaksin', 'posyandu', 'kesehatan'];
        $message = strtolower($message);

        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    private function getServiceContext()
    {
        $db = \Config\Database::connect();

        $layanan = $db->table('layanan')
                      ->select('nama_layanan, kategori, deskripsi, hari, jam_mulai, jam_selesai')
                      ->get()
                      ->getResultArray();

        if (empty($layanan)) {
            return '';
        }

        $context = "Berikut layanan Posyandu yang tersedia:\n";
        foreach ($layanan as $row) {
            $context .= "- {$row['nama_layanan']} ({$row['kategori']})";
            if (!empty($row['hari'])) {
                $context .= ", hari {$row['hari']}";
            }
            if (!empty($row['jam_mulai']) && !empty($row['jam_selesai'])) {
                $context .= " jam {$row['jam_mulai']}–{$row['jam_selesai']}";
            }
            $context .= "\n";
        }

        return $context;
    }
}
