<h2>View Contact Message</h2>

<div class="message-detail">
    <div class="message-header">
        <h3>From: <?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8') ?></a></p>
        <p><strong>Received:</strong> <?= date('F d, Y \a\t H:i', strtotime($message['created_at'])) ?></p>
        <p><strong>Status:</strong> 
            <?php if ($message['status'] == 'unread'): ?>
                <span class="status-unread">Unread</span>
            <?php else: ?>
                <span class="status-read">Read</span>
            <?php endif; ?>
        </p>
    </div>
    
    <div class="message-body">
        <h4>Message:</h4>
        <p><?= nl2br(htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8')) ?></p>
    </div>
    
    <div class="message-actions">
        <a href="messages.php" class="btn-back">← Back to Messages</a>
        <form method="post" action="deleteMessage.php" style="display:inline;">
            <input type="hidden" name="id" value="<?= $message['id'] ?>">
            <button type="submit" class="btn-delete" onclick="return confirm('Delete this message?')">Delete Message</button>
        </form>
    </div>
</div>

<style>
.message-detail {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    max-width: 800px;
}

.message-header {
    border-bottom: 2px solid #eee;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.message-header h3 {
    margin: 0 0 10px 0;
    color: #333;
}

.message-header p {
    margin: 5px 0;
    color: #666;
}

.status-unread {
    background: #ffc107;
    color: #000;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: bold;
}

.status-read {
    background: #28a745;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
}

.message-body {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.message-body h4 {
    margin-top: 0;
    color: #333;
}

.message-body p {
    line-height: 1.6;
    color: #444;
}

.message-actions {
    display: flex;
    gap: 10px;
}

.btn-back {
    background: #6c757d;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
}

.btn-delete {
    background: #dc3545;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
</style>