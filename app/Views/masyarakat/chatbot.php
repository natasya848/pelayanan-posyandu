<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
    <title>Chatbot Posyandu - Konsultasi Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #AED6F1, #fff);
            font-family: 'Nunito', sans-serif;
            padding-top: 20px;
            padding-left: 20px;
            padding-right: 20px;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .chat-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            height: 80vh;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            background: linear-gradient(135deg, #AED6F1, #85C1E9);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }
        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            max-height: calc(80vh - 200px);
        }
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 10px;
            max-width: 70%;
            word-wrap: break-word;
        }
        .message.user {
            background-color: #5DADE2;
            color: white;
            margin-left: auto;
            text-align: right;
        }
        .message.bot {
            background-color: #f8f9fa;
            color: #333;
            border: 1px solid #e9ecef;
        }
        .chat-input-container {
            padding: 20px;
            border-top: 1px solid #e9ecef;
            background: white;
            border-radius: 0 0 15px 15px;
        }
        .chat-input {
            border: 2px solid #AED6F1;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 16px;
            width: 100%;
        }
        .chat-input:focus {
            outline: none;
            border-color: #5DADE2;
            box-shadow: 0 0 0 0.2rem rgba(93, 173, 226, 0.25);
        }
        .btn-send {
            background-color: #5DADE2;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            transition: background-color 0.3s ease;
        }
        .btn-send:hover {
            background-color: #3498DB;
        }
        .typing-indicator {
            display: none;
            font-style: italic;
            color: #666;
            padding: 10px 15px;
        }
        .nav-icons {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }
        .nav-icon {
            background: #5DADE2;
            color: white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.5rem;
            transition: background-color 0.3s ease;
        }
        .nav-icon:hover {
            background-color: #3498DB;
        }
        .welcome-message {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="nav-icons">
        <a href="<?= base_url('masyarakat') ?>" class="nav-icon" title="Dashboard">
            <i class="bi bi-house-door"></i>
        </a>
        <a href="<?= base_url('logout') ?>" class="nav-icon" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>

    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="chat-container">
                    <div class="chat-header">
                        <h3><i class="bi bi-chat-dots me-2"></i>Chatbot Posyandu</h3>
                        <p class="mb-0">Konsultasi kesehatan dengan AI yang siap membantu Anda</p>
                    </div>

                    <div class="chat-messages" id="chat-messages">
                        <div class="welcome-message">
                            <i class="bi bi-robot" style="font-size: 3rem; color: #5DADE2;"></i>
                            <h5>Selamat datang di Chatbot Posyandu!</h5>
                            <p>Saya di sini untuk membantu Anda dengan pertanyaan seputar kesehatan ibu, anak, dan lansia. Silakan ajukan pertanyaan Anda.</p>
                        </div>
                    </div>

                    <div class="typing-indicator" id="typing-indicator">
                        <i class="bi bi-three-dots"></i> Chatbot sedang mengetik...
                    </div>

                    <div class="chat-input-container">
                        <div class="input-group">
                            <input type="text" class="chat-input" id="message-input" placeholder="Ketik pesan Anda di sini..." maxlength="500">
                            <button class="btn-send" id="send-button">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const messageInput = document.getElementById('message-input');
        const sendButton = document.getElementById('send-button');
        const chatMessages = document.getElementById('chat-messages');
        const typingIndicator = document.getElementById('typing-indicator');

        // Load chat history on page load
        window.addEventListener('load', loadChatHistory);

        // Send message on button click
        sendButton.addEventListener('click', sendMessage);

        // Send message on Enter key press
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        async function sendMessage() {
            const message = messageInput.value.trim();
            if (!message) return;

            // Add user message to chat
            addMessage(message, 'user');
            messageInput.value = '';

            // Show typing indicator
            typingIndicator.style.display = 'block';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const response = await fetch('<?= base_url('chatbot/send_message') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();

                // Hide typing indicator
                typingIndicator.style.display = 'none';

                if (data.success) {
                    addMessage(data.response, 'bot');
                } else {
                    addMessage('Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot');
                }
            } catch (error) {
                typingIndicator.style.display = 'none';
                addMessage('Maaf, tidak dapat terhubung ke server. Silakan coba lagi.', 'bot');
                console.error('Error:', error);
            }
        }

        function addMessage(text, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}`;
            messageDiv.textContent = text;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function loadChatHistory() {
            try {
                const response = await fetch('<?= base_url('chatbot/get_history') ?>', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (data.success && data.history.length > 0) {
                    // Clear welcome message
                    chatMessages.innerHTML = '';

                    // Add chat history
                    data.history.forEach(msg => {
                        addMessage(msg.message, msg.sender === 'user' ? 'user' : 'bot');
                    });
                }
            } catch (error) {
                console.error('Error loading chat history:', error);
            }
        }
    </script>
</body>
</html>
