
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Visitor Slideshow</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>

    <div class="main-container">

        <div class="glass-card">

            <div class="logo">✦</div>

            <p class="small-heading">CAPTURE • SHARE • REMEMBER</p>

            <h1>Visitor <span>Slideshow</span></h1>

            <p class="description">
                Every visit has a memory. Upload your favourite
                photographs and let them become part of our slideshow.
            </p>

            <form action="upload.php" method="POST"
                  enctype="multipart/form-data">

                <div class="form-group">

                    <label for="name">Your Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="photos">Choose Your Photographs</label>

                    <input
                        type="file"
                        id="photos"
                        name="photos[]"
                        accept=".jpg,.jpeg,.png,.webp"
                        multiple
                        required
                    >

                    <p class="help-text">
                        JPEG, PNG or WebP · Maximum 5 MB per photo
                    </p>

                </div>

                <div class="consent-box">

                    <input
                        type="checkbox"
                        id="consent"
                        name="consent"
                        value="yes"
                        required
                    >

                    <label for="consent">
                        I agree that my uploaded photographs may be
                        displayed publicly in the visitor slideshow.
                    </label>

                </div>

                <button type="submit" class="upload-button">
                    Upload My Photos <span>↗</span>
                </button>

            </form>

            <div class="bottom-links">

                <a href="display.php">View Slideshow</a>

                <span>•</span>

                <a href="delete_photos.php">Delete My Photos</a>

            </div>

            <p class="footer-text">
                Made for memories that last ♡
            </p>

        </div>

    </div>

</body>
</html>
