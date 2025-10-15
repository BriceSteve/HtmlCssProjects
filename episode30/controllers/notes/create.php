<?php
$db = new DataBase();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $errors = [];

   if (! Validator::string($_POST['body'])) {
      $errors['body'] = 'A Body is required';
   }
   if (! Validator::string($_POST['body'], 1, 1000)) {
      $errors['body'] = 'the Body can not be more than 1,000 characters';
   }
   if (empty($errors)) {
      $db->query('INSERT INTO notes(body, user_id) VALUES (:body, :user_id)', [
         'body' => $_POST['body'],
         'user_id' => 1
      ]);
   }
}
include 'view/notes/create.view.php';
