<!-- Success/Error Messages -->
<?php if (isset($addSuccess) && $addSuccess): ?>
    <div class="success">✓ Author added successfully!</div>
<?php endif; ?>

<?php if (isset($editSuccess) && $editSuccess): ?>
    <div class="success">✓ Author updated successfully!</div>
<?php endif; ?>

<?php if (isset($deleteSuccess) && $deleteSuccess): ?>
    <div class="success">✓ Author deleted successfully!</div>
<?php endif; ?>

<?php if (isset($deleteError) && $deleteError): ?>
    <div class="error">✗ Cannot delete author who has questions. Please delete their questions first.</div>
<?php endif; ?>

<h2>Manage Authors (Students)</h2>

<!-- XÓA 1 TRONG 2 DÒNG DUPLICATE NÀY -->
<p>
    <a href="/coursework_1/admin/authorManagement/addAuthor.php" class="btn-add">+ Add New Author</a>
</p>

<?php if (empty($authors)): ?>
    <p>No authors found. <a href="/coursework_1/admin/authorManagement/addAuthor.php">Add your first author</a>.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Questions Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($authors as $author): ?>
            <tr>
                <td><?= htmlspecialchars($author['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($author['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= countQuestionsByAuthor($pdo, $author['id']) ?></td>
                <td>
                    <!-- SỬA: Thêm đường dẫn tuyệt đối -->
                    <a href="/coursework_1/admin/authorManagement/editAuthor.php?id=<?= $author['id'] ?>" class="btn-edit">Edit</a>
                    
                    <!-- Đã đúng rồi, giữ nguyên -->
                    <form action="/coursework_1/admin/authorManagement/deleteAuthor.php" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $author['id'] ?>">
                        <input type="submit" value="Delete" class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this author?');">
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