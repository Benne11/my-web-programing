<?php
function query($pdo, $sql, $parameters = []){
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}


function totalQuestions($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM question');
    $row = $query->fetch(PDO::FETCH_NUM);
    return $row[0];
}
function totalQuestionsApproved($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM question WHERE status = :status', [':status' => 'approved']);
    $row = $query->fetch(PDO::FETCH_NUM);
    return $row[0];
}
//
function getQuestion($pdo, $id){
    $parameters = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM question WHERE id =:id', $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);  // ✅ PHẢI có PDO::FETCH_ASSOC
}
//

//
function updateQuestion($pdo, $id, $questiontext){
    $query = 'UPDATE question SET questiontext = :questiontext, status = :status WHERE id = :id';
    $parameters =[':questiontext' => $questiontext, ':status' => 'pending', ':id' => $id];
    query($pdo, $query, $parameters);
}
function deleteQuestion($pdo, $id){
    $paremeters = [':id' => $id];
    query($pdo, 'DELETE FROM question WHERE id = :id', $paremeters);
}
function insertQuestion($pdo, $questiontext, $questiondate, $imageid, $authorid, $categoryid, $status= 'pending'){
    $query = 'INSERT INTO question (questiontext, questiondate, imageid, authorid, categoryid, status) VALUES (:questiontext, :questiondate, :imageid, :authorid, :categoryid, :status)';
    $parameters = [
        ':questiontext' => $questiontext,
        ':questiondate' => $questiondate,
        ':imageid' => $imageid,
        ':authorid' => $authorid,
        ':categoryid' => $categoryid,
        ':status' => $status
    ];
    query($pdo, $query, $parameters);
}

function allQuestions($pdo, $status = 'approved'){
    $sql = 'SELECT
                question.id AS id,
                question.questiontext,
                question.questiondate,
                question.status,
                author.name AS name,
                author.email AS email,
                category.categoryName AS categoryName,
                images.img AS imageFile
                
            FROM question
            INNER JOIN author ON question.authorid = author.id
            INNER JOIN category ON question.categoryid = category.id
            INNER JOIN images ON question.imageid = images.id
            WHERE question.status = :status
            ORDER BY question.questiondate DESC';
    $questions = query($pdo, $sql, [':status' => $status]);  
    return $questions->fetchAll(PDO::FETCH_ASSOC); 
}

function allAuthors($pdo){
    $authors = query($pdo, 'SELECT * FROM author');
    return $authors->fetchAll(PDO::FETCH_ASSOC);
}
function pendingQuestions($pdo){
    return allQuestions($pdo, 'pending');
}
function approveQuestion($pdo, $id){
    $query = 'UPDATE question SET status = :status WHERE id = :id';
    $parameters =[':status' => 'approved', ':id' => $id];
    query($pdo, $query, $parameters);
}
function rejectQuestion($pdo, $id){
    $query = 'UPDATE question SET status = :status WHERE id = :id';
    $parameters =[':status' => 'rejected', ':id' => $id];
    query($pdo, $query, $parameters);
}
/// Search functionality
function searchQuestions($pdo, $search='', $categoryID=''){
    $sql = 'SELECT
                question.id AS id,
                question.questiontext,
                question.questiondate,
                question.status,
                author.name AS name,
                author.email AS email,
                category.categoryName AS categoryName,
                images.img AS imageFile
            FROM question
            INNER JOIN author ON question.authorid = author.id
            INNER JOIN category ON question.categoryid = category.id
            INNER JOIN images ON question.imageid = images.id
            WHERE question.status = :status';
    $parameters = [':status' => 'approved'];
    if ($search) {
        $sql .= ' AND question.questiontext LIKE :search';
        $parameters[':search'] = '%' . $search . '%';
    }
    if ($categoryID) {
        $sql .= ' AND category.id = :categoryID';
        $parameters[':categoryID'] = $categoryID;
    }
    $sql .= ' ORDER BY question.questiondate DESC';
    $questions = query($pdo, $sql, $parameters);
    return $questions->fetchAll(PDO::FETCH_ASSOC);
}

//pagination and search function


// Search with Pagination
function searchQuestionsWithPagination($pdo, $search='', $categoryID='', $page=1, $perPage=5){
    $offset = ($page - 1) * $perPage;
    
    $sql = 'SELECT
                question.id AS id,
                question.questiontext,
                question.questiondate,
                question.status,
                author.name AS name,
                author.email AS email,
                category.categoryName AS categoryName,
                images.img AS imageFile
            FROM question
            INNER JOIN author ON question.authorid = author.id
            INNER JOIN category ON question.categoryid = category.id
            INNER JOIN images ON question.imageid = images.id
            WHERE question.status = :status';
    
    $parameters = [':status' => 'approved'];
    
    // Add search condition
    if ($search) {
        $sql .= ' AND question.questiontext LIKE :search';
        $parameters[':search'] = '%' . $search . '%';
    }
    
    // Thêm điều kiện category
    if ($categoryID) {
        $sql .= ' AND category.id = :categoryID';
        $parameters[':categoryID'] = $categoryID;
    }
    
    $sql .= ' ORDER BY question.questiondate DESC
              LIMIT :limit OFFSET :offset';
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':status', $parameters[':status'], PDO::PARAM_STR);
    
    if (isset($parameters[':search'])) {
        $stmt->bindValue(':search', $parameters[':search'], PDO::PARAM_STR);
    }
    
    if (isset($parameters[':categoryID'])) {
        $stmt->bindValue(':categoryID', $parameters[':categoryID'], PDO::PARAM_INT);
    }
    
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// count results for search (for pagination)
function countSearchQuestions($pdo, $search='', $categoryID=''){
    $sql = 'SELECT COUNT(*) FROM question 
            WHERE question.status = :status';
    
    $parameters = [':status' => 'approved'];
    
    if ($search) {
        $sql .= ' AND question.questiontext LIKE :search';
        $parameters[':search'] = '%' . $search . '%';
    }
    
    if ($categoryID) {
        $sql .= ' AND question.categoryid = :categoryID';
        $parameters[':categoryID'] = $categoryID;
    }
    
    $stmt = query($pdo, $sql, $parameters);
    return $stmt->fetchColumn();
}

//=======================================================
//AUTHOR MANAGEMENT!!!!!!!!!!!!!!!
//========================================================
// get all authors
function getAllAuthors($pdo, $name,$email){
    $query = $pdo->prepare('SELECT * FROM author WHERE name = :name AND email = :email');
    $query->execute([':name' => $name, ':email' => $email]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}
//take 1 author by id
function getAuthorById($pdo, $id){
    $parameters = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM author WHERE id =:id', $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);  
}
// add author
function addAuthor($pdo, $name, $email){
    $query = 'INSERT INTO author(name,email) VALUES (:name, :email)';
    $parameters = [
        ':name' => $name,
        ':email' => $email
    ];
    query($pdo, $query, $parameters);
}
// update author
function updateAuthor($pdo, $id, $name, $email){
    $query = 'UPDATE author SET name = :name, email = :email WHERE id = :id';
    $parameters =[
        ':name' => $name,
        ':email' => $email,
        ':id' => $id
    ];
    query($pdo, $query, $parameters);
}
// delete author
function deleteAuthorById($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM author WHERE id = :id', $parameters);
}
// count questions by author
function countQuestionsByAuthor($pdo, $authorId){
    $query = query($pdo, 'SELECT COUNT(*) FROM question WHERE authorid = :authorid', [':authorid' => $authorId]);
    return $query->fetchColumn();
}
//========================================================
// function Category Management
//========================================================
function allCategories($pdo){
    $categories = query($pdo, 'SELECT * FROM category');
    return $categories->fetchAll(PDO::FETCH_ASSOC);
}
// take 1 category by id
function getCategoryById($pdo, $id){
    $parameters = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM category WHERE id =:id', $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}
// add new category
function addCategory($pdo, $categoryName){
    $query = 'INSERT INTO category(categoryName) VALUES (:categoryName)';
    $parameters = [
        ':categoryName' => $categoryName
    ];
    query($pdo, $query, $parameters);
}
function updateCategory($pdo, $id, $categoryName){
    $query = 'UPDATE category SET categoryName = :categoryName WHERE id = :id';
    $parameters =[
        ':categoryName' => $categoryName,
        ':id' => $id
    ];
    query($pdo, $query, $parameters);
}
//delete category
function deleteCategoryById($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM category WHERE id = :id', $parameters);
}
// count questions by category
function countQuestionsByCategory($pdo, $categoryId){
    $query = query($pdo, 'SELECT COUNT(*) FROM question WHERE categoryid = :categoryid', [':categoryid' => $categoryId]);
    return $query->fetchColumn();
}


//========================================================
// function contact management
//========================================================
// get all contacts
function getAllContacts($pdo){
    $contacts = query($pdo, 'SELECT * FROM contact_messages');
    return $contacts->fetchAll(PDO::FETCH_ASSOC);
}
// get contact by id
function getContactById($pdo, $id){
    $parameters = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM contact_messages WHERE id =:id', $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);  
}
// insert a contact message


function insertContactMessage($pdo, $name, $email, $message){
    $query = 'INSERT INTO contact_messages (name, email, message, created_at) 
              VALUES (:name, :email, :message, NOW())';  // ✅ Đổi thành created_at
    $parameters = [
        ':name' => $name,
        ':email' => $email,
        ':message' => $message
    ];
    query($pdo, $query, $parameters);
}
// mark contact message as read
function markContactAsRead($pdo, $id){
    $query = 'UPDATE contact_messages SET status = :status WHERE id = :id';
    $parameters =[':status' => 'read', ':id' => $id];
    query($pdo, $query, $parameters);
}
// delete contact message
function deleteContactById($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM contact_messages WHERE id = :id', $parameters);
}
//get unread contact count(for admin dashboard)
function getUnreadContactCount($pdo){
    $query = query($pdo, "SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
    return $query->fetchColumn();
}
?>