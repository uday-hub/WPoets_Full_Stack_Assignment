<?php

include '../config/db.php';

header('Content-Type: application/json');

if (!isset($_POST['category_id'])) {
    echo json_encode([]);
    exit;
}

$category_id = (int) $_POST['category_id'];

$query = mysqli_query(
    $conn,
    "SELECT
        id,
        category_id,
        badge_text,
        heading,
        button_text,
        button_link,
        image,
        sort_order
    FROM slides
    WHERE category_id = $category_id
    ORDER BY sort_order ASC"
);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {

    $data[] = [
        "id" => $row["id"],
        "category_id" => $row["category_id"],
        "badge_text" => htmlspecialchars($row["badge_text"]),
        "heading" => htmlspecialchars($row["heading"]),
        "button_text" => htmlspecialchars($row["button_text"]),
        "button_link" => htmlspecialchars($row["button_link"]),
        "image" => $row["image"],
        "sort_order" => $row["sort_order"]
    ];

}

echo json_encode($data);

exit;

?>