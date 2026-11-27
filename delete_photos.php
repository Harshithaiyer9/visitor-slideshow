
<?php

include "db.php";

$message = "";

// Check whether delete form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = strtolower(trim($_POST["email"] ?? ""));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (!isset($_COOKIE["visitor_token"])) {

        $message = "Visitor verification failed. Please use your original browser.";

    } else {

        // Hash the browser token
        $token_hash = hash("sha256", $_COOKIE["visitor_token"]);

        // Find visitor using email and token hash
        $stmt = $conn->prepare(
            "SELECT id FROM visitors
             WHERE email = ? AND token_hash = ?"
        );

        $stmt->bind_param("ss", $email, $token_hash);
        $stmt->execute();

        $result = $stmt->get_result();
        $visitor = $result->fetch_assoc();

        if ($visitor) {

            $visitor_id = $visitor["id"];

            // Get photo paths before deleting database records
            $photo_stmt = $conn->prepare(
                "SELECT photo_path FROM photos WHERE visitor_id = ?"
            );

            $photo_stmt->bind_param("i", $visitor_id);
            $photo_stmt->execute();

            $photo_result = $photo_stmt->get_result();

            $photo_paths = [];

            while ($row = $photo_result->fetch_assoc()) {
                $photo_paths[] = $row["photo_path"];
            }

            // Delete photo records from database
            $delete_stmt = $conn->prepare(
                "DELETE FROM photos WHERE visitor_id = ?"
            );

            $delete_stmt->bind_param("i", $visitor_id);

            if ($delete_stmt->execute()) {

                // Delete actual photograph files
                for ($i = 0; $i < count($photo_paths); $i++) {

                    if (file_exists($photo_paths[$i])) {
                        unlink($photo_paths[$i]);
                    }

                }

                $message = "Your photographs have been deleted successfully.";

            } else {

                $message = "Could not delete your photographs.";

            }

        } else {

            $message = "Visitor verification failed. Check your email and browser.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Delete My Photos</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="main-container">

        <div class="glass-card">

            <h1>Delete <span>My Photos</span></h1>

            <p class="description">
                Enter your registered email address to remove
                your uploaded photographs.
            </p>

            <?php if ($message != "") { ?>

                <p class="status-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php } ?>

            <form method="POST" action="delete_photos.php">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your registered email"
                        required
                    >

                </div>

                <button type="submit" class="upload-button">
                    Delete My Photos
                </button>

            </form>

            <a href="index.php">Back to Home</a>

        </div>

    </div>

</body>

</html>
