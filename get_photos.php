
<?php

include "db.php";

// Tell browser that the response contains JSON
header("Content-Type: application/json");

// Get all saved photographs
$sql = "SELECT id, photo_path
        FROM photos
        WHERE consent_given = 1
        ORDER BY uploaded_at ASC, id ASC";

$result = $conn->query($sql);

$photos = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $photos[] = [
            "id" => $row["id"],
            "photo_path" => $row["photo_path"]
        ];

    }

}

// Send photographs to JavaScript
echo json_encode($photos);

?>
