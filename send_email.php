<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Get the JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Your email address where you want to receive comments
$to_email = "kuttyhack7@gmail.com"; // CHANGE THIS
$subject = "New Comment from Website";

// Prepare email content
$name = htmlspecialchars($data['name']);
$email = htmlspecialchars($data['email']);
$comment = htmlspecialchars($data['comment']);
$timestamp = $data['timestamp'];

$message = "
<html>
<head>
    <title>New Comment</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; border: 1px solid #ddd; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #333; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>New Comment Received</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <span class='label'>Name:</span><br>
                $name
            </div>
            <div class='field'>
                <span class='label'>Email:</span><br>
                $email
            </div>
            <div class='field'>
                <span class='label'>Time:</span><br>
                $timestamp
            </div>
            <div class='field'>
                <span class='label'>Comment:</span><br>
                $comment
            </div>
        </div>
    </div>
</body>
</html>
";

// Email headers
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: Website Comment Form <no-reply@yourdomain.com>" . "\r\n";
$headers .= "Reply-To: $name <$email>" . "\r\n";

// Send email
if (mail($to_email, $subject, $message, $headers)) {
    echo json_encode([
        'success' => true,
        'message' => 'Comment sent successfully!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send email. Please try again later.'
    ]);
}
?>
