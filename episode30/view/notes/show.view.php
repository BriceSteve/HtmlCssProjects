<?php
include(__DIR__ . '/../partials/head.php');
include(__DIR__ . '/../partials/nav.php');
?>
<main>
    <h2 class="my-3"> <?php echo $heading; ?></h2>
    <p class="text-success fw-bold"><?= $note['body'] ?></p>
</main>
<?php
include(__DIR__ . '/../partials/footer.php');
