Tech stack
HTML
HTML is used to create the structure of the application, including upload forms, input fields, buttons and slideshow elements.

CSS
CSS is used to style the application and provide a visually attractive and responsive interface.

JavaScript
JavaScript is used to automatically change photographs every 5 seconds and request new photograph information from the server every 3 seconds.
The fetch() function is used to communicate with the PHP endpoint without refreshing the slideshow page.

PHP
PHP is used for server-side processing.
It handles:
Visitor registration.
Email validation.
Browser token generation and verification.
Photograph MIME type and size validation.
Saving uploaded files.
Database operations.
Photograph deletion.
PHP was selected because it integrates directly with MySQL and is supported by XAMPP.

MySQL
MySQL is used to store visitor details and photograph metadata.
It provides relational tables and foreign-key relationships between visitors and photographs.

XAMPP
XAMPP provides a local development environment containing Apache and MySQL.


Database Design
The application uses two main relational tables.
Visitors Table
Stores information about each registered visitor.
Column
Description
id
Primary key
name
Visitor name
email
Unique visitor email
token_hash
Hashed browser token
created_a
Registration timestamp

Photos Table
Stores photograph information.
Column
Description
id
Primary key
vsitor_id
Foreign key referencing visitors.id
photo_path
Photograph file path
original_name
Original filename
file_type
Photograph MIME type
file_size
Photograph size
consent_given
Display consent
uploaded_at
Upload timestamp

architecture diagram
    A[Visitor] --> B[index.php]
    B --> C[upload.php]
    C --> D[db.php]
    C --> E[uploads folder]
    D --> F[(MySQL Database)]

    G[display.php] --> H[script.js]
    H --> I[get_photos.php]
    I --> F

    J[delete_photos.php] --> F
    J --> E