<?php


$databaseHost = "localhost";
$dataUserName = "root";
$dataPassword = "";
$databaseName = "fdl_crud";


$conn = mysqli_connect($databaseHost,$dataUserName,$dataPassword,$databaseName);

if(!$conn){
    echo "something went wrong!";
}
