<?php

include "./include/Header.php";
$errors = $_SESSION['errors'] ?? null;
$old = $_SESSION['old'] ?? null;
?>
<div class="col-lg-5 mx-auto mt-5">
    <div class="card">
        <div class="card-header">Add ToDo</div>
        <div class="card-body">
            <form action="./Controller/ToDostore.php" method="POST">
                <div class="form-group">
                    <input value="<?= $old['title'] ?? '' ?>" type="text" placeholder="ToDo Title" class="form-control <?= isset($errors['title_error']) ? 'is-invalid': '' ?>" name="title">
                    <span class="text-danger"><?= $errors['title_error'] ?? null ?></span>
                </div>
                <div class="form-group my-2">
                    <input value="<?= $old['detail'] ?? '' ?>" type="text" name="detail" placeholder="ToDo Description" class="form-control <?= isset($errors['detail_error']) ? 'is-invalid': '' ?>" name="detail" >
                    <span class="text-danger"><?= $errors['detail_error'] ?? null ?></span>
                </div>
                <div class="form-group my-2">
                    <label>Deadline</label>
                    <input value="<?= $old['deadline'] ?? '' ?>" type="date" class="form-control" name="deadline">
                    </div>
                <button class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>
<?php
include "./include/Footer.php";

?>

