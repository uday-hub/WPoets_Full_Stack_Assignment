<?php
include '../config/db.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM categories WHERE id=$id"
);

$data = mysqli_fetch_assoc($result);

if(!empty($data['icon']))
{
    $file = '../uploads/' . $data['icon'];

    if(file_exists($file))
    {
        unlink($file);
    }
}

mysqli_query(
    $conn,
    "DELETE FROM categories WHERE id=$id"
);

header("Location: categories.php?msg=Category Deleted Successfully");
exit;