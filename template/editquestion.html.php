
<?php if (!empty($question)): ?>
<form action="" method="post">
    <input type="hidden" name="id" value="<?=htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8');?>">
    <label for="questiontext">Edit your question:</label><br>
    <textarea name="questiontext" rows="4" cols="50" required><?=htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8');?></textarea>
    <input type="submit" name="submit" value="Save">
</form>
<?php else: ?>
<p>Question data unavailable.</p>
<?php endif; ?>