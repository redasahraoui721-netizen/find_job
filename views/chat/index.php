<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-comments me-2"></i> Chat
                        <?php echo isset($_GET['with_id']) ? '(ID: ' . htmlspecialchars($_GET['with_id']) . ')' : ''; ?>
                    </h5>
                    <a href="javascript:history.back()" class="btn btn-sm btn-light">Back</a>
                </div>
                <div class="card-body" style="height: 400px; overflow-y: auto; background-color: #f8f9fa;">
                    <?php if (empty($messages)): ?>
                        <p class="text-center text-muted mt-5">No messages yet. Start the conversation!</p>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <?php
                            $isMe = ($msg['sender_type'] === 'user' && $_SESSION['user_type'] === 'employee') ||
                                ($msg['sender_type'] === 'company' && $_SESSION['user_type'] === 'company');

                            // But sender_id must also match my ID to be ME.
                            // If I am User 1. Sender Type User, Sender ID 1 -> ME.
                            // If I am Company 2. Sender Type Company, Sender ID 2 -> ME.
                    
                            $actuallyMe = false;
                            if ($_SESSION['user_type'] == 'employee' && $msg['sender_type'] == 'user' && $msg['sender_id'] == $_SESSION['user_id'])
                                $actuallyMe = true;
                            if ($_SESSION['user_type'] == 'company' && $msg['sender_type'] == 'company' && $msg['sender_id'] == $_SESSION['user_id'])
                                $actuallyMe = true;
                            ?>
                            <div
                                class="d-flex mb-3 <?php echo $actuallyMe ? 'justify-content-end' : 'justify-content-start'; ?>">
                                <div class="p-3 rounded-3 <?php echo $actuallyMe ? 'bg-primary text-white' : 'bg-white border'; ?>"
                                    style="max-width: 75%;">
                                    <p class="mb-0">
                                        <?php echo htmlspecialchars($msg['message']); ?>
                                    </p>
                                    <small class="<?php echo $actuallyMe ? 'text-light' : 'text-muted'; ?>"
                                        style="font-size: 0.7rem;">
                                        <?php echo date('H:i', strtotime($msg['sent_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <form action="/find%20job/controllers/ChatController.php?action=send" method="POST">
                        <input type="hidden" name="receiver_id"
                            value="<?php echo htmlspecialchars($_GET['with_id'] ?? ''); ?>">
                        <div class="input-group">
                            <input type="text" name="message" class="form-control" placeholder="Type a message..."
                                required autocomplete="off">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i>
                                Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>