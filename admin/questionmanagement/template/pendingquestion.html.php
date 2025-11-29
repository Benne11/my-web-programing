<h2>Questions Pending - Waiting for Admin Approval</h2>

<?php if (empty($pendingQuestions)): ?>
    <p style="color: green; font-weight: bold;">✅ There are no questions pending approval!</p>
<?php else: ?>
    <p>There are <strong><?= count($pendingQuestions) ?></strong> questions which wait to approve:</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Question Text</th>
                <th>Date</th>
                <th>Author</th>
                <th>Category</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pendingQuestions as $question): ?>
                <tr>
                    <td><?= htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($question['questiondate'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($question['categoryName'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span style="background: orange; color: white; padding: 5px 10px; border-radius: 5px;">
                            <?= htmlspecialchars($question['status'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td>
                        <form method="post" action="approvequestion.php" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $question['id'] ?>">
                            <button type="submit" style="background: green; color: white; padding: 5px 15px; border: none; cursor: pointer; border-radius: 5px;">
                                ✅ Approve
                            </button>
                        </form>
                        
                        <form method="post" action="rejectquestion.php" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $question['id'] ?>">
                            <button type="submit" style="background: red; color: white; padding: 5px 15px; border: none; cursor: pointer; border-radius: 5px;" 
                                    onclick="return confirm('Bạn chắc chắn muốn reject question này?')">
                                ❌ Reject
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<br>
<a href="question.php">← Back to question List</a>