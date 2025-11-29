<form action ="" method="post">
    <label for ='questiontext'>Type your question here;</label>
    <textarea name="questiontext" rows="3" cols="40"></textarea>
    <select name="author">
        <option value="">Select an author</option>
        <?php foreach($authors as $author): ?>
            <option value="<?=htmlspecialchars($author['id'], ENT_QUOTES, 'UTF-8')?>">
            <?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="category" required>
        <option value="">Select a category</option>
        <?php foreach($categories as $category): ?>
            <option value="<?=htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8')?>">
            <?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="images">
        <option value="">Select an image</option>
        <?php foreach($images as $image): ?>
            <option value="<?=htmlspecialchars($image, ENT_QUOTES, 'UTF-8')?>">
            <?=htmlspecialchars($image, ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="submit" name="submit" value="Add">

</form>
