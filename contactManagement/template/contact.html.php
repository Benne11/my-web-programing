
<div class="contact-container">
    <h2>Contact Administrator</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            ✅ Your message has been sent successfully! The administrator will review it soon.
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
            ❌ 
            <?php 
            if ($_GET['error'] == 'empty') echo 'Please fill in all fields.';
            elseif ($_GET['error'] == 'invalid_email') echo 'Please enter a valid email address.';
            else echo 'An error occurred. Please try again.';
            ?>
        </div>
    <?php endif; ?>
    
    <div class="contact-form">
        <h3>Send a Message</h3>
        <form method="post" action="addContact.php" class="contact-form">
            <div class="form-group">
                <label for="name">Your Name: *</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       required 
                       minlength="2"
                       placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email">Your Email: *</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       required
                       placeholder="your.email@example.com">
            </div>
            
            <div class="form-group">
                <label for="message">Your Message: *</label>
                <textarea id="message" 
                         name="message" 
                         rows="6" 
                         required 
                         minlength="10"
                         placeholder="Describe your question or issue..."></textarea>
            </div>
            
            <button type="submit" class="btn-primary">Send Message</button>
        </form>
    </div>
    
    <div class="contact-info">
        <p><strong>Note:</strong> Messages are reviewed by administrators. You should receive a response within 24-48 hours.</p>
    </div>
</div>

<style>
.contact-container {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
}

.success-message {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.error-message {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.contact-form {
    background: #f9f9f9;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
}

.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.contact-info {
    margin-top: 20px;
    padding: 15px;
    background: #e7f3ff;
    border-left: 4px solid #007bff;
    border-radius: 4px;
}
</style>