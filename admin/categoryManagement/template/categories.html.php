<!-- Success/Error Messages -->
<?php if (isset($addSuccess) && $addSuccess): ?>
    <div class="success">✓ Category added successfully!</div>
<?php endif; ?>

<?php if (isset($editSuccess) && $editSuccess): ?>
    <div class="success">✓ Category updated successfully!</div>
<?php endif; ?>

<?php if (isset($deleteSuccess) && $deleteSuccess): ?>
    <div class="success">✓ Category deleted successfully!</div>
<?php endif; ?>

<?php if (isset($deleteError) && $deleteError): ?>
    <div class="error">✗ Cannot delete category that has questions. Please delete the questions first.</div>
<?php endif; ?>

<h2>Manage Categories (Modules)</h2>

<p>
    <a href="/coursework_1/admin/categoryManagement/addCategory.php" class="btn-add">+ Add New Category</a>
</p>

<?php if (empty($categories)): ?>
    <p>No categories found. <a href="/coursework_1/admin/categoryManagement/addCategory.php">Add your first category</a>.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Questions Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?php
                    // Đếm số questions của category này
                    $count = countQuestionsByCategory($pdo, $category['id']);
                    echo $count;
                    ?>
                </td>
                <td>
                    <a href="/coursework_1/admin/categoryManagement/editCategory.php?id=<?= $category['id'] ?>" class="btn-edit">Edit</a>
                    
                    <form action="/coursework_1/admin/categoryManagement/deleteCategory.php" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $category['id'] ?>">
                        <input type="submit" value="Delete" class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this category?');">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<style>
    .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 12px;
        margin: 10px 0;
        border-radius: 4px;
    }
    
    .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 12px;
        margin: 10px 0;
        border-radius: 4px;
    }
    
    .btn-add {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 4px;
        display: inline-block;
        margin: 10px 0;
    }
    
    .btn-add:hover {
        background-color: #218838;
    }
    
    .btn-edit {
        background-color: #007bff;
        color: white;
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 3px;
        margin-right: 5px;
    }
    
    .btn-edit:hover {
        background-color: #0056b3;
    }
    
    .btn-delete {
        background-color: #dc3545;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }
    
    .btn-delete:hover {
        background-color: #c82333;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    
    th {
        background-color: #f8f9fa;
        font-weight: bold;
        color: #333;
    }
    
    tr:hover {
        background-color: #f5f5f5;
    }
</style>