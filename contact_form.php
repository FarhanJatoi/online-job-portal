<?php
// Database connection
$servername = "localhost/127.0.0.1/jmp_db"; // Change this to your database server name
$username = "root"; // Change this to your database username
$password = ""; // Change this to your database password
$dbname = "jmp_db"; // Change this to your database name

// Admin email
$admin_email = "bsf2002030sohaibnaseer@gmail.com"; // Change this to your admin email address

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Insert data into database
    $sql = "INSERT INTO contact_form (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Send email to admin
        $to = $admin_email;
        $subject = "New Contact Form Submission";
        $body = "Name: $name\nEmail: $email\nSubject: $subject\nMessage: $message";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            echo "Thank you for your message. We will get back to you soon.";
        } else {
            echo "Failed to send email. Please try again later.";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>
