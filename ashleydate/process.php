<?php
// Include configuration
require_once 'config.php';

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $restaurant = $_POST['restaurant'] ?? '';
    $sm_establishment = $_POST['sm_establishment'] ?? '';
    $other_establishment = $_POST['other_establishment'] ?? '';
    $meetup = $_POST['meetup'] ?? '';
    
    // Validate required fields
    if (empty($date) || empty($time) || empty($fullname) || empty($email) || empty($restaurant) || empty($meetup)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        exit;
    }
    
    // If "Other" is selected, use the custom establishment name
    if ($sm_establishment === 'Other' && !empty($other_establishment)) {
        $sm_establishment = $other_establishment;
    }
    
    // If SM Baliwag is selected, append establishment to restaurant field
    if (!empty($sm_establishment) && strpos($restaurant, 'SM City Baliwag') !== false) {
        $restaurant .= ' - ' . $sm_establishment;
    }
    
    // Save to database
    try {
        $stmt = $pdo->prepare("INSERT INTO date_responses (date, time, fullname, email, restaurant, sm_establishment, meetup, submitted_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$date, $time, $fullname, $email, $restaurant, $sm_establishment, $meetup]);
    } catch(PDOException $e) {
        // If table doesn't exist, create it
        if ($e->getCode() == '42S02') {
            createTable($pdo);
            // Try inserting again
            $stmt = $pdo->prepare("INSERT INTO date_responses (date, time, fullname, email, restaurant, sm_establishment, meetup, submitted_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$date, $time, $fullname, $email, $restaurant, $sm_establishment, $meetup]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
            exit;
        }
    }
    
    // Send email notification using PHPMailer
    $emailSent = sendEmailWithPHPMailer($date, $time, $fullname, $email, $restaurant, $sm_establishment, $meetup);
    
    echo json_encode(['success' => true, 'email_sent' => $emailSent]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

function createTable($pdo) {
    $sql = "CREATE TABLE date_responses (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        date DATE NOT NULL,
        time TIME NOT NULL,
        fullname VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        restaurant TEXT NOT NULL,
        sm_establishment VARCHAR(255) DEFAULT NULL,
        meetup VARCHAR(500) NOT NULL,
        submitted_at DATETIME NOT NULL
    )";
    
    $pdo->exec($sql);
}

function sendEmailWithPHPMailer($date, $time, $fullname, $email, $restaurant, $sm_establishment, $meetup) {
    try {
        // Create a new PHPMailer instance
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port = SMTP_PORT;
        
        // Enable verbose debug output (optional)
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        
        // Recipients
        $mail->setFrom(SMTP_USERNAME, 'Date Invitation System');
        $mail->addAddress(YOUR_EMAIL, YOUR_NAME);
        $mail->addReplyTo($email, $fullname);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Date Response from $fullname";
        
        $establishmentInfo = !empty($sm_establishment) ? "<div class='detail'><span class='label'>Establishment:</span> $sm_establishment</div>" : "";
        
        $mail->Body = "
        <html>
        <head>
            <title>New Date Response</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
                .header { background: linear-gradient(135deg, #ff6b9d, #ffc3e1); color: white; padding: 20px; border-radius: 10px 10px 0 0; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .detail { margin-bottom: 10px; padding: 8px; background: white; border-radius: 5px; }
                .label { font-weight: bold; color: #ff6b9d; display: inline-block; width: 130px; }
                .celebrate { text-align: center; font-size: 24px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>You Have a Date! 💖</h1>
                </div>
                <div class='content'>
                    <div class='celebrate'>🎉 Congratulations! 🎉</div>
                    <div class='detail'><span class='label'>Name:</span> $fullname</div>
                    <div class='detail'><span class='label'>Email:</span> $email</div>
                    <div class='detail'><span class='label'>Date:</span> $date</div>
                    <div class='detail'><span class='label'>Time:</span> $time</div>
                    <div class='detail'><span class='label'>Restaurant:</span> $restaurant</div>
                    $establishmentInfo
                    <div class='detail'><span class='label'>Meet Up:</span> $meetup</div>
                    <div class='detail'><span class='label'>Submitted:</span> " . date('Y-m-d H:i:s') . "</div>
                    <div class='celebrate'>💕 Get ready for your date! 💕</div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Alternative plain text version
        $establishmentText = !empty($sm_establishment) ? "\nEstablishment: $sm_establishment" : "";
        $mail->AltBody = "New Date Response\n\nName: $fullname\nEmail: $email\nDate: $date\nTime: $time\nRestaurant: $restaurant$establishmentText\nMeet Up: $meetup\nSubmitted: " . date('Y-m-d H:i:s');
        
        // Send the email
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        // Log the error but don't show it to the user
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>