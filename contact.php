<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form input
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Setup mail content
    $to      = "edukate@gmail.com"; // <-- Change to your email
    $subject = "New Contact Form Submission";
    $body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
        echo "<script>alert('Message sent successfully!'); window.location.href='contact.html';</script>";
    } else {
        echo "<script>alert('Failed to send message.'); window.location.href='contact.html';</script>";
    }
}
?>
