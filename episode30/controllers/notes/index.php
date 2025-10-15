<?php 
$db = new DataBase();

$notes = $db->query("select * from notes where user_id = 1")->get();
$heading = "My Notes";
require 'view/notes/index.view.php';