<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatHistoryModel extends Model
{
    protected $table = 'chat_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'role', 'message', 'created_at'];

    public function saveMessage($userId, $role, $message)
    {
        $data = [
            'user_id'    => $userId,
            'role'       => $role,
            'message'    => $message,
            'created_at' => date('Y-m-d H:i:s')
        ];

        return $this->insert($data);
    }

    public function getHistory($userId, $limit = 10)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('id', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
