<?php
$db = new DataBase();
$currentUserId = 1;

//ici on selectionne les notes de l'utilisateur courant authentifier
$note = $db->query("select * from notes where id = :id", [
    'id' => $_GET['id']
])->findOrFail();

if (! $note) {
    abort();
}

if ($note['user_id'] !== $currentUserId) {
    abort(Response::FORBIDDEN); //Unauthorised to see that view
}
$heading = "Note";
require 'view/notes/show.view.php';

// je dois souvent penser a separer la logique relative a mon application dans differentes classe