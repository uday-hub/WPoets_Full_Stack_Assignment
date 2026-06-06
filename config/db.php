<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "wpoets_task"
);

if($conn->connect_error){
    die("Connection Failed");
}