<?php
// controllers/ChatController.php
require_once __DIR__ . '/../models/Message.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /find%20job/views/login.php');
    exit;
}

class ChatController
{
    public function index()
    {
        $otherId = $_GET['with_id'] ?? null; // The ID of the person/company we are chatting with

        if (!$otherId) {
            // If no ID provided, maybe show list of contacts? 
            // For simplicity, just show empty state or redirect back
            header('Location: /find%20job/index.php');
            exit;
        }

        $messageModel = new Message();
        $messages = $messageModel->getMessages($_SESSION['user_type'], $_SESSION['user_id'], $otherId);

        // We need the name of the person we are chatting with
        // Simplification: Just passing ID for now or fetching simple name if I had models ready
        // I'll leave name fetching for the view or separate logic to keep it simple as I didn't create a generic 'Entity' model.
        // I'll pass $otherId to view.

        include __DIR__ . '/../views/chat/index.php';
    }

    public function send()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otherId = $_POST['receiver_id'];
            $message = $_POST['message'];

            $messageModel = new Message();
            $messageModel->sendMessage($_SESSION['user_type'], $_SESSION['user_id'], $otherId, $message);

            header("Location: /find%20job/controllers/ChatController.php?with_id=$otherId");
            exit;
        }
    }
}

// Router
if (isset($_GET['action']) && $_GET['action'] == 'send') {
    $controller = new ChatController();
    $controller->send();
} else {
    $controller = new ChatController();
    $controller->index();
}
?>