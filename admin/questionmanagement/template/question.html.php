<p><?=$totalQuestions?> Questions have been submitted to the Internet Question Database</p>
<?php if (empty($questions)): ?>
    <p style="text-align:center; color:#999; padding:2em;">Không có câu hỏi nào trong database.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Author</th>
                <th>Question</th>
                <th>Date</th>
                <th>Category</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($questions as $question): ?>
            <tr>
                <td>
                    <strong><?=htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8')?></strong>
                    <small><a href="mailto:<?=htmlspecialchars($question['email'], ENT_QUOTES,'UTF-8')?>"><?=htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8')?></a></small>
                </td>
                <td><?=htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8')?></td>
                <td><?=date('D j M Y', strtotime($question['questiondate']))?></td>
                <td><?=htmlspecialchars($question['categoryName'] ?? 'N/A', ENT_QUOTES, 'UTF-8')?></td>
                <td>
                    <?php if (!empty($question['imageFile'])): ?>
                        <img src="../../images/<?=htmlspecialchars($question['imageFile'], ENT_QUOTES,'UTF-8')?>" alt="<?=htmlspecialchars($question['imageFile'], ENT_QUOTES, 'UTF-8')?>">
                    <?php else: ?>
                        <em>No image</em>
                    <?php endif; ?>
                    
                </td>
                <td>
                    <a href="editquestion.php?id=<?=$question['id']?>" class="btn-edit">Edit</a>
                    <form action="deletequestion.php" method="post">
                        <input type="hidden" name="id" value="<?=htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8')?>">
                        <input type="submit" value="Delete" onclick="return confirm('Are you sure you want to delete this question?');">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>