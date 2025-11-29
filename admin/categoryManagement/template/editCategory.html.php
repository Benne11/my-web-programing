<?php if (isset($error)): ?>
    <div class="error">✗ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<h2>Edit Category</h2>

<?php if (!empty($category)): ?>
<form action="" method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') ?>">
    
    <div class="form-group">
        <label for="categoryName">Category Name: <span class="required">*</span></label>
        <input type="text" 
               id="categoryName" 
               name="categoryName" 
               value="<?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8') ?>"
               required 
               minlength="2"
               maxlength="100">
    </div>
    
    <div class="form-actions">
        <input type="submit" value="Save Changes" class="btn-submit">
        <a href="/coursework_1/categoryManagement/categories.php" class="btn-cancel">Cancel</a>
    </div>
</form>
<?php else: ?>
    <p>Category data unavailable.</p>
<?php endif; ?>

<style>
    .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 4px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }
    
    .required {
        color: #dc3545;
    }
    
    input[type="text"] {
        width: 100%;
        max-width: 400px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }
    
    input[type="text"]:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }
    
    .form-actions {
        margin-top: 25px;
    }
    
    .btn-submit {
        background-color: #007bff;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        margin-right: 10px;
    }
    
    .btn-submit:hover {
        background-color: #0056b3;
    }
    
    .btn-cancel {
        background-color: #6c757d;
        color: white;
        padding: 10px 25px;
        text-decoration: none;
        border-radius: 4px;
        display: inline-block;
    }
    
    .btn-cancel:hover {
        background-color: #5a6268;
    }
</style>