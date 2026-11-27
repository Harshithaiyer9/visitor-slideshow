
<?php

include "db.php";

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request.");
}

// Get visitor details
$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$consent = $_POST["consent"] ?? "";

// Validate name and email
if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid name and email.");
}

// Check consent
if ($consent != "yes") {
    die("Please agree to the photo display consent.");
}

// Check whether photos were selected
if (!isset($_FILES["photos"])) {
    die("Please select photographs.");
}

$files = $_FILES["photos"];

// Allowed image types
$allowed_types = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

// Check all photos before saving
$valid_files = [];

$file_info = new finfo(FILEINFO_MIME_TYPE);

for ($i = 0; $i < count($files["name"]); $i++) {

    // Check upload errors
    if ($files["error"][$i] != UPLOAD_ERR_OK) {
        die("A photograph could not be uploaded.");
    }

    // Check maximum size: 5 MB
    if ($files["size"][$i] > 5 * 1024 * 1024) {
        die("Each photograph must be 5 MB or smaller.");
    }

    // Check actual file type
    $mime_type = $file_info->file($files["tmp_name"][$i]);

    if (!isset($allowed_types[$mime_type])) {
        die("Only JPEG, PNG and WebP images are allowed.");
    }

    // Store validated photo details temporarily
    $valid_files[] = [
        "tmp_name" => $files["tmp_name"][$i],
        "extension" => $allowed_types[$mime_type],
        "original_name" => basename($files["name"][$i]),
        "file_type" => $mime_type,
        "file_size" => $files["size"][$i]
    ];
}

// Find visitor using email
$stmt = $conn->prepare(
    "SELECT id, token_hash FROM visitors WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

$visitor = $result->fetch_assoc();

$cookie_path = "/";

// Check whether visitor already exists
if ($visitor) {

    $visitor_id = $visitor["id"];

    // Check existing browser token
    if (!empty($visitor["token_hash"])) {

        if (!isset($_COOKIE["visitor_token"])) {
            die("Please use your original browser to upload photos.");
        }

        $entered_hash = hash(
            "sha256",
            $_COOKIE["visitor_token"]
        );

        if (!hash_equals($visitor["token_hash"], $entered_hash)) {
            die("Visitor verification failed.");
        }

    } else {

        // Register a token for an existing sample visitor
        $visitor_token = bin2hex(random_bytes(32));

        $token_hash = hash("sha256", $visitor_token);

        $update_token = $conn->prepare(
            "UPDATE visitors SET token_hash = ? WHERE id = ?"
        );

        $update_token->bind_param("si", $token_hash, $visitor_id);

        if (!$update_token->execute()) {
            die("Could not register visitor token.");
        }

        // Save original token in browser cookie
        setcookie("visitor_token", $visitor_token, [
            "expires" => time() + (365 * 24 * 60 * 60),
            "path" => $cookie_path,
            "httponly" => true,
            "samesite" => "Lax"
        ]);
    }

    // Update visitor name
    $update = $conn->prepare(
        "UPDATE visitors SET name = ? WHERE id = ?"
    );

    $update->bind_param("si", $name, $visitor_id);
    $update->execute();

} else {

    // Create a new visitor token
    $visitor_token = bin2hex(random_bytes(32));

    // Store only its hash in database
    $token_hash = hash("sha256", $visitor_token);

    // Insert new visitor
    $insert = $conn->prepare(
        "INSERT INTO visitors (name, email, token_hash)
         VALUES (?, ?, ?)"
    );

    $insert->bind_param("sss", $name, $email, $token_hash);

    if (!$insert->execute()) {
        die("Could not register visitor.");
    }

    $visitor_id = $conn->insert_id;

    // Save token in browser cookie
    setcookie("visitor_token", $visitor_token, [
        "expires" => time() + (365 * 24 * 60 * 60),
        "path" => $cookie_path,
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

// Create uploads folder if it does not exist
$upload_folder = "uploads/";

if (!is_dir($upload_folder)) {
    mkdir($upload_folder, 0755, true);
}

// Begin database transaction for photo records
$conn->begin_transaction();

// Keep track of successfully saved files
$saved_files = [];

$upload_failed = false;

// Save photographs
for ($i = 0; $i < count($valid_files); $i++) {

    $file = $valid_files[$i];

    // Generate a unique filename
    $filename = bin2hex(random_bytes(16)) . "." . $file["extension"];

    $destination = $upload_folder . $filename;

    // Move photo into uploads folder
    if (move_uploaded_file($file["tmp_name"], $destination)) {

        $photo_path = $destination;
        $original_name = $file["original_name"];
        $file_type = $file["file_type"];
        $file_size = $file["file_size"];

        // Insert photo information after file is saved
        $photo_stmt = $conn->prepare(
            "INSERT INTO photos
            (visitor_id, photo_path, original_name,
             file_type, file_size, consent_given)
            VALUES (?, ?, ?, ?, ?, 1)"
        );

        $photo_stmt->bind_param(
            "isssi",
            $visitor_id,
            $photo_path,
            $original_name,
            $file_type,
            $file_size
        );

        if ($photo_stmt->execute()) {

            $saved_files[] = $destination;

        } else {

            // Database insertion failed
            unlink($destination);

            $upload_failed = true;
            break;
        }

    } else {

        // File could not be saved
        $upload_failed = true;
        break;
    }
}

// Check whether all photos were saved
if ($upload_failed) {

    // Cancel all photo database insertions
    $conn->rollback();

    // Remove files already saved during this upload
    for ($i = 0; $i < count($saved_files); $i++) {

        if (file_exists($saved_files[$i])) {
            unlink($saved_files[$i]);
        }

    }

    die("Upload failed. Please try again.");

} else {

    // Save all photo database insertions
    $conn->commit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="main-container">

        <div class="glass-card">

            <div class="logo">✓</div>

            <h1>Upload <span>Successful!</span></h1>

            <p class="description">
                Your photographs have been saved successfully.
                They will appear in the visitor slideshow.
            </p>

            <a href="index.php">Upload More Photos</a>

            <a href="display.php">View Slideshow</a>

        </div>

    </div>

</body>
</html>
