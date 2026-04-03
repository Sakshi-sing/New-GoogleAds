<?php
// Database connection ko yahan connect kiya
include('db_config.php');

if (isset($_POST['submit'])) {
    // Data sanitize karna
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 1. Database mein save karna
    $sql = "INSERT INTO leads (name, email, website, service, message) 
            VALUES ('$name', '$email', '$website', '$service', '$message')";

    if ($conn->query($sql) === TRUE) {
        
        // 2. Mail bhejna (Live server par kaam karega)
        $to      = "info@brandagain.com"; 
        $subject = "New Inquiry: $service from $name";
        $body    = "Aapko ek naya inquiry mila hai:\n\n" .
                   "Name: $name\n" .
                   "Email: $email\n" .
                   "Website: $website\n" .
                   "Service: $service\n" .
                   "Message: $message";
        
        $headers = "From: webmaster@yourdomain.com";

        @mail($to, $subject, $body, $headers);

        // 3. return index page 
        header("Location: index.php?status=success#contact-form");
        exit();

    } else {
        echo "Database Error: " . $conn->error;
    }
}

$conn->close();
?>