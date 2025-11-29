
<?php if (isset($editedSuccess) && $editedSuccess): ?>
    <div style="padding: 15px; margin-bottom: 20px; background: #4CAF50; color: white; border-radius: 5px; text-align: center; animation: fadeIn 0.5s;">
        ✅ <strong>Question updated successfully!</strong> It is now pending admin approval.
    </div>
<?php endif; ?>
<!--  massage add sucess-->
<?php if(isset($_GET['added']) && $_GET['added'] === 'success'): ?>
    <div style="padding: 15px; margin-bottom: 20px; background: #4CAF50; color: white; border-radius: 5px; text-align: center; animation: fadeIn 0.5s;">
        ✅ <strong>Question added successfully!</strong> It is now pending admin approval.
    </div>
<?php endif; ?>
<!--  massage delete sucess-->

<?php if(isset($_GET['deleted']) && $_GET['deleted'] === 'success'): ?>
    <div style="padding: 15px; margin-bottom: 20px; background: #ff9800; color: white; border-radius: 5px; text-align: center; animation: fadeIn 0.5s;">
        ⏳ <strong>Warning!</strong> Your question is deleted
    </div>
<?php endif; ?>

<?php if (isset($deletedPending) && $deletedPending): ?>
    <div style="padding: 15px; margin-bottom: 20px; background: #ff9800; color: white; border-radius: 5px; text-align: center; animation: fadeIn 0.5s;">
        ⏳ <strong>Delete request submitted!</strong> Your question is pending admin approval for deletion.
    </div>
<?php endif; ?>
<!-- Total Questions list -->
<p><?=$totalQuestions?> Questions have been submitted to the Internet Question Database</p>

<!-- ✅ FORM SEARCH ĐẶT Ở ĐÂY -->
<form method="get" action="question.php" style="margin-bottom: 20px; padding: 20px; background: #f5f5f5; border-radius: 5px;">
    <input type="text" name="search" placeholder="Search questions..." 
           value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>"
           style="padding: 10px; width: 300px; margin-right: 10px;">
    
    <select name="category" style="padding: 10px; margin-right: 10px;">
        <option value="">All Categories</option>
        <?php 
        $categories = allCategories($pdo);
        foreach ($categories as $cat): 
        ?>
            <option value="<?= $cat['id'] ?>" 
                    <?= (isset($categoryFilter) && $categoryFilter == $cat['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['categoryName'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 5px;">
        🔍 Search
    </button>
    <a href="question.php" style="padding: 10px 15px; background: #f44336; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;">
        ❌ Clear
    </a>
</form>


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
                        <img src="../images/<?=htmlspecialchars($question['imageFile'], ENT_QUOTES,'UTF-8')?>" alt="<?=htmlspecialchars($question['imageFile'], ENT_QUOTES, 'UTF-8')?>">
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

<!--Pagination Controls-->
<div style ="margin-top=20px; text-align: center;">
    <?php if ($page > 1):?>
        <a href="?search=<?= urlencode($search ?? '') ?>&category=<?= urlencode($categoryFilter ?? '') ?>&page=<?= $page - 1 ?>" 
           style="padding: 10px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; margin: 5px;">
            ← Previous
        </a>
        
    <?php endif; ?>
    <span style="padding:10px; font-weight: bold;">
        Page <?=$page?> of <?=$totalPages?>
    </span>

    <?php if ($page < $totalPages): ?>
        <a href="?search=<?= urlencode($search ?? '') ?>&category=<?= urlencode($categoryFilter ?? '') ?>&page=<?= $page + 1 ?>" 
           style="padding: 10px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; margin: 5px;">
            Next →
        </a>
    <?php endif; ?>
</div>