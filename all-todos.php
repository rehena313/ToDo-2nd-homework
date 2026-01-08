<?php
include "./include/Header.php";
include "./database/env.php";
$query = "SELECT * FROM `todos` ORDER BY deadline DESC";
$res = mysqli_query($conn, $query);
$todos = mysqli_fetch_all($res, 1);



?>
<div class="container my-5">
    <div class="row">
        <?php
        foreach($todos as $todo){
        ?>
             <div class="col-lg-4 mb-3">
         <div class="card">
            <div class="card-header"><?= $todo['title'] ?> - <span class="badge bg-<?= $todo['is_complete'] ? 'success' : 'warning'?>-subtle text-<?= $todo['is_complete'] ? 'success' : 'warning'?>"><?= $todo['is_complete'] ? 'completed' : 'pending'?></span></div>
            <div class="card-body">
                <p><?= $todo['detail'] ?></p>
                <b><?= $todo['deadline'] ?></b>
        </div>
            <div class="card-footer">
                <a class="<?= $todo['is_complete'] ? 'disabled' : ''?> btn btn-sm btn-primary" href="">Mark as complete</a>
                <a class="<?= $todo['is_complete'] ? 'disabled' : ''?> btn btn-sm btn-warning" href="">Edit</a>
                <a class="<?= $todo['is_complete'] ? 'disabled' : ''?> btn btn-sm btn-danger" href="">Delete</a>
            </div>
         </div>
        </div>
        <?php
        }
        ?>
       
    </div>
</div>
<?php
include "./include/Footer.php"
?>