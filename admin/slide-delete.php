<?php

include '../config/db.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM slides WHERE id=$id"
);

$slide = mysqli_fetch_assoc($result);

if($slide)
{
    if(!empty($slide['image']))
    {
        $file = '../uploads/'.$slide['image'];

        if(file_exists($file))
        {
            unlink($file);
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM slides WHERE id=$id"
    );
}

header("Location: slides.php?msg=Slide Deleted Successfully");
exit;