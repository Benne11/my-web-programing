<h2>Contact Messages 
    <?php if ($unreadCount > 0): ?>
        <span class="badge-unread"><?= $unreadCount ?> unread</span>
    <?php endif; ?>
</h2>

<?php if (isset($_GET['deleted'])): ?>
    <div class="success-message">✅ Message deleted successfully!</div>
<?php endif; ?>

<?php if (empty($messages)): ?>
    <p>No messages yet.</p>
<?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message Preview</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr class="<?= $msg['status'] == 'unread' ? 'unread-row' : '' ?>">
                    <td>
                        <?php if ($msg['status'] == 'unread'): ?>
                            <span class="status-badge unread">📧 Unread</span>
                        <?php else: ?>
                            <span class="status-badge read">✓ Read</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($msg['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($msg['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(substr($msg['message'], 0, 50), ENT_QUOTES, 'UTF-8') ?>...</td>
                    <td><?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></td>
                    <td>
                        <a href="viewMessage.php?id=<?= $msg['id'] ?>" class="btn-view">View</a>
                        <form method="post" action="deleteMessage.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                            <button type="submit" class="btn-delete" onclick="return confirm('Delete this message?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<style>
.badge-unread {
    background: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 14px;
    margin-left: 10px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.admin-table th {
    background: #333;
    color: white;
    padding: 12px;
    text-align: left;
}

.admin-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.unread-row {
    background-color: #fff3cd;
    font-weight: bold;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
}

.status-badge.unread {
    background: #ffc107;
    color: #000;
}

.status-badge.read {
    background: #28a745;
    color: white;
}

.btn-view {
    background: #007bff;
    color: white;
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 4px;
    margin-right: 5px;
}

.btn-delete {
    background: #dc3545;
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.success-message {
    background: #d4edda;
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 15px;
}
</style>