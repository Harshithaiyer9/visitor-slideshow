
// Store all photographs received from database
let photos = [];

// Current photograph position
let currentIndex = 0;

// Check whether slideshow has started
let hasStarted = false;

// Get HTML elements
let slideshowImage = document.getElementById("slideshow-image");

let emptyMessage = document.getElementById("empty-message");

let photoCounter = document.getElementById("photo-counter");


// Fetch photographs from PHP
function loadPhotos() {

    fetch("get_photos.php")

        .then(response => {

            if (!response.ok) {
                throw new Error("Could not contact server");
            }

            return response.json();

        })

        .then(data => {

            // Remember the photograph currently displayed
            let currentPhotoId = null;

            if (hasStarted && photos.length > 0) {
                currentPhotoId = photos[currentIndex].id;
            }

            // Update photograph list
            photos = data;

            // No photographs available
            if (photos.length == 0) {

                slideshowImage.style.display = "none";

                emptyMessage.style.display = "block";

                photoCounter.innerHTML = "No photographs yet";

                hasStarted = false;

                currentIndex = 0;

            } else {

                slideshowImage.style.display = "block";

                emptyMessage.style.display = "none";

                // Preserve the currently displayed photo
                if (currentPhotoId != null) {

                    let newIndex = photos.findIndex(
                        photo => photo.id == currentPhotoId
                    );

                    if (newIndex != -1) {
                        currentIndex = newIndex;
                    } else {
                        currentIndex = 0;
                    }

                }

                // Start slideshow when first photo arrives
                if (!hasStarted) {

                    currentIndex = 0;

                    showPhoto();

                    hasStarted = true;

                }

            }

        })

        .catch(error => {

            console.log("Error loading photographs:", error);

        });

}


// Display current photograph
function showPhoto() {

    if (photos.length == 0) {
        return;
    }

    // Make sure index is within the list
    if (currentIndex >= photos.length) {
        currentIndex = 0;
    }

    let photo = photos[currentIndex];

    // Display photograph
    slideshowImage.src = photo.photo_path;

    // Update photo number
    photoCounter.innerHTML =
        "Photo " + (currentIndex + 1) + " of " + photos.length;

}


// Move to next photograph
function nextPhoto() {

    if (photos.length == 0) {
        return;
    }

    currentIndex++;

    // Return to first photograph after last one
    if (currentIndex >= photos.length) {
        currentIndex = 0;
    }

    showPhoto();

}


// Change photograph every 5 seconds
setInterval(nextPhoto, 5000);


// Check for new photographs every 3 seconds
setInterval(loadPhotos, 3000);


// Load photographs when slideshow opens
loadPhotos();
