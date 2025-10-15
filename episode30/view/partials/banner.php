<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <?php 
  include "../function.php"; 
  ?>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a href="" class="navbar-brand">Tutorial Republic</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav">
          <a href="./index.view.php" class="nav-item nav-link <?= uri('/index')?'active':''?>">Home</a>
          <a href="./about.view.php" class="nav-item nav-link <?= uri('/about')?'active':''?>">About</a>
          <a href="./contact.view.php" class="nav-item nav-link <?= uri('/contact')?'active':''?>">Contact</a>
        </div>
      </div>
    </div>
  </nav>