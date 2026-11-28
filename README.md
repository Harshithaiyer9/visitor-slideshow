# Visitor Slideshow

1. Project Overview
Visitor Slideshow is a web-based application that allows visitors to upload their photographs using their name and email address. The uploaded photographs are displayed automatically on a separate slideshow page.
The main purpose of this application is to provide a simple platform where multiple visitors can contribute photographs and see them displayed in a common slideshow.
Visitors can return later using the same browser to upload additional photographs. The application uses a browser cookie containing a unique random token to recognise returning visitors.
The slideshow automatically changes photographs every 5 seconds and checks the server periodically for newly uploaded photographs.

2. Main Features
Visitor Registration
Visitors enter their name and email address before uploading photographs.
Email addresses are used to identify existing visitors.
Visitor information is stored in the MySQL database.

Photograph Upload
Visitors can select and upload multiple photographs.
Supported formats are JPEG, PNG and WebP.
Each photograph must be 5 MB or smaller.
Photographs are stored in the uploads folder.
Unique filenames are generated to avoid filename conflicts.

Returning Visitor Identification
A random token is generated for each new visitor.
The token is stored in the visitor's browser as a cookie.
The browser cookie is used to recognise returning visitors.

public Slideshow
Uploaded photographs are displayed on a separate page.
Each photograph is displayed for 5 seconds.
JavaScript automatically moves to the next photograph.


Photograph Deletion
Visitors can request deletion of their previously uploaded photographs.
The application verifies the visitor using their email address and browser token.
The corresponding photograph records and files are deleted.

Consent
Visitors must agree to the photograph display consent before uploading.
Only photographs with consent are retrieved for the public slideshow.

3. Technology Stack
HTML CSS JS PHP XAMPP MYSQL GIT GITHUB

4. Project Requirements
XAMPP with Apache and MySQL.
PHP with MySQLi support.
A web browser such as Google Chrome.

5. Database Structure
The project uses a MySQL database named `visitor_slideshow`.

visitors table
Stores visitor information.

Fields:
- id: Primary key.
- name: Visitor's name.
- email: Visitor's email address (unique).
- token_hash: Hashed browser token.
- created_at: Visitor registration date and time.

photos table
Stores information about uploaded photographs.

Fields:
- id: Primary key.
- visitor_id: References the visitors table.
- photo_path: Location of the photograph.
- original_name: Original uploaded filename.
- file_type: Actual MIME type of the photograph.
- file_size: Photograph size in bytes.
- consent_given: Records photograph display consent.
- uploaded_at: Upload date and time.


6. Setup and Installation Instructions
Create the Database
1. Open a browser.
2. Visit `http://localhost/phpmyadmin/`.
3. Open the Import option.
4. Select the project's `database.sql` file.
5. Click Import.

This creates the visitor_slideshow database and its tables.
If the database was already imported and the token_hash column was added separately, do not import the SQL file again without checking the existing data.

Step: Configure Database Connection

Open db.php and verify the following settings:
- Host: localhost
- Username: root
- Password: Empty by default in a standard XAMPP setup.
- Database: visitor_slideshow
- Port: The MySQL port configured in XAMPP.
The database port must match the port shown in the XAMPP Control Panel.

Step: Check the Upload Folder
Make sure the uploads folder exists inside the project directory.
The application saves uploaded photographs in this folder.

Step: View the Slideshow
Uploaded photographs should appear automatically.

How to Use the Application-
1. Open the visitor upload page.
2. Enter your name and email address.
3. Select one or more photographs.
4. Agree to the photograph display consent.
5. Click the upload button.
6. After successful upload, open the slideshow page.
7. Photographs change automatically every 5 seconds.
8. Returning visitors can upload more photographs using the same browser.
9. Visitors can use the deletion option to delete their photographs.

Security and Validation
- email addresses are validated.
- photograph MIME types are checked using PHP Fileinfo.
- photograph size is restricted to 5 MB per file.
- unique filenames are generated for uploaded photographs.
- prepared statements are used for database queries involving visitor input.
- browser tokens are generated using random_bytes().
- only token hashes are stored in the database.
- the uploads folder is excluded from Git except for its .gitkeep file.
- the .env file, if used locally, must not be committed.


Future Improvements
1.email verification for visitor identity recovery.
2.a more advanced authentication and recovery process.
3.omprove error handling and automated testing.
4.deploy the application to a web hosting platform.

