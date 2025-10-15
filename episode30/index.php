<?php
//Charger toutes les routes et tous les fichiers
require 'function.php';
require 'Database.php';
require 'Validator.php';
require 'Response.php';
require 'router.php';
/*$db = new DataBase();
$id = $_GET['id'];
$query = "select * from post where id = :id";
$posts = $db->query($query, ['id' => $id])->fetch();
dd($posts);*/
