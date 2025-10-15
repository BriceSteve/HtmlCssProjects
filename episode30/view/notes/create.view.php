<?php
include (__DIR__.'/../partials/head1.php');
include (__DIR__.'/../partials/nav.php');
?>
<main>
    <div class="container">
        <h1 class="col display-3 text-warning text-center my-4">Create a note</h1>
        <div class="formi" style=" width:400px; margin:0 auto;">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="body" class="form-label">Description</label>
                    <textarea name="body" id="body" class="form-control"><?= isset($_POST['body']) ??'' ?></textarea>
                    <?php if (isset($errors['body'])) : ?>
                        <p class="text-danger mt-1">
                            <?= $errors['body']; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <p>
                    <button type="submit" class="btn btn-primary mt-1">Create</button>
                </p>
            </form>
        </div>

    </div>
</main>
<?php
include (__DIR__.'/../partials/footer1.php');

