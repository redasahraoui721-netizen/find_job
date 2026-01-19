<?php
// models/Message.php
require_once __DIR__ . '/../config/db.php';

class Message
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function sendMessage($senderType, $senderId, $receiverId, $message)
    {
        $stmt = $this->pdo->prepare("INSERT INTO messages (sender_type, sender_id, receiver_id, message) VALUES (:st, :sid, :rid, :msg)");
        return $stmt->execute([
            ':st' => $senderType,
            ':sid' => $senderId,
            ':rid' => $receiverId,
            ':msg' => $message
        ]);
    }

    public function getMessages($userType, $userId, $otherId)
    {
        // Logic to fetch conversation between userId and otherId
        // If userType is 'employee', userId is sender_id (as user) or receiver_id (as user)
        // Check schema: sender_type ENUM('user', 'company')

        // If current user is Employee (ID: U1), talking to Company (ID: C1).
        // Messages: (sender_type='user' AND sender_id=U1 AND receiver_id=C1) 
        //        OR (sender_type='company' AND sender_id=C1 AND receiver_id=U1)

        $sql = "SELECT * FROM messages 
                WHERE (sender_type = 'user' AND sender_id = :uid AND receiver_id = :cid) 
                   OR (sender_type = 'company' AND sender_id = :cid AND receiver_id = :uid)
                ORDER BY sent_at ASC";

        $params = [
            ':uid' => ($userType === 'employee') ? $userId : $otherId,
            ':cid' => ($userType === 'company') ? $userId : $otherId
        ];

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
?>