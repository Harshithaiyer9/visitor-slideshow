1.Visitor Identification
Assumption: Visitors should be identified using their email addresses.
Why i chose: The application needs a way to recognise visitors when they return to upload more photographs. Email addresses provide a simple identifier and are stored as unique values in the visitors table.

2.Returning Visitor Verification
Assumption: A returning visitor should use the same browser that was used during the initial registration.
Why i chose: The requirements needed a way to recognise returning visitors without asking them to register every time. A random token stored in a browser cookie was selected.

3.Photograph Formats, Photograph Size Limit
Assumption: Only JPEG, PNG and WebP photographs should be accepted.
Why i chose: These are commonly used image formats supported by modern browsers. Restricting the formats also makes server-side validation easier.
Each photograph should have a maximum size of 5 MB.
Large photographs can consume server storage and increase upload time. A 5 MB limit provides a reasonable restriction for this project.

4.Photograph Display Consent
Assumption: Visitors must agree to public photograph display before uploading.
Why i chose: The photographs are displayed on a common slideshow page. Consent is therefore required before displaying a visitor's photographs.

5.Slideshow Duration
Assumption: Each photograph should remain visible for 5 seconds.
Why i cose: Five seconds provides enough time for viewers to see a photograph while allowing the slideshow to move continuously.

6.Automatic New Photograph Detection
Assumption: The slideshow should check the server every 3 seconds for new photographs.
Why i chose: The slideshow should not require a manual page refresh when another visitor uploads a photograph. Periodic requests using JavaScript fetch() provide a simple solution.

7.Photograph Ordering
Assumption: Photographs should be displayed in upload order.
Why i chose: Displaying older photographs before newer photographs creates a simple and predictable slideshow sequence. The database query orders photographs using uploaded_at and id in ascending order.

8.Photograph Deletion
Assumption: A visitor should be able to delete all photographs associated with their visitor account.
Why i chose: The deletion option gives visitors control over their previously uploaded photographs.

9.Database Design
Assumption: Visitor information and photograph information should be stored in separate tables.
why i chose: One visitor can upload multiple photographs. A separate photos table with visitor_id as a foreign key avoids repeating visitor details for every photograph.

