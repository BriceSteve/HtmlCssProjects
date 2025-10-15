<?php
include(__DIR__ . '/../partials/head.php');
include(__DIR__ . '/../partials/nav.php');
//_DIR_ donne le chemin absolu du repertoire courant
?>
<main>
    <h2 class="my-3"> <?php echo $heading; ?></h2>
    <ul class="list-group my-4">
        <?php foreach ($notes as $note): ?>
            <li class="list-group-item">
                <a href="/note?id=<?= $note['id'] ?>"><?= htmlspecialchars($note['body']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="mt-2 fw-bold text-primary"><a href="/notes/create">Create a note</a></p>
</main>
<?php
include(__DIR__ . '/../partials/footer.php');
