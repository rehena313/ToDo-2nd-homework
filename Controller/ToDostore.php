<?php


session_start();
$title = $_REQUEST['title'];
$detail = $_REQUEST['detail'];
$deadline = $_REQUEST['deadline'];
$errors = [];

//*title validate
if(empty($title)){
 $errors['title_error'] = "title?";
} else if(strlen($title) > 60){
  $errors['title_error'] = "exceed limits";  
}
    
//*description validate
if(strlen($detail) > 10){
 $errors['detail_error'] = "exceed limits";    
}

//*error occured
if(count(value: $errors) > 0){
    //*Redirect with errors
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_REQUEST;
    header("location: ../index.php");
} else {

  include "../database/env.php";
$query = "INSERT INTO `todos`(`title`, `detail`, `deadline`) VALUES ('$title','$detail','$deadline')";
$res = mysqli_query($conn, $query);

if($res){
  $_SESSION['msg'] = [
    'type' => 'success',
    'content' => 'ToDo added successfully'
  ];
  header("Location: ../all-todos.php");
}
}