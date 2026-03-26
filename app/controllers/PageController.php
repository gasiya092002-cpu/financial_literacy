<?php
session_start();

class PageController {
    
    public function handleContact() {
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'contact') {
            $name = htmlspecialchars($_POST['name']);
            $email = htmlspecialchars($_POST['email']);
            $subject = htmlspecialchars($_POST['subject']);
            $message = htmlspecialchars($_POST['message']);
            
            // Here you would typically send an email or save to database
            // For demo purposes, we'll just log and redirect
            
            $logMessage = "Contact Form Submission:\n";
            $logMessage .= "Name: $name\n";
            $logMessage .= "Email: $email\n";
            $logMessage .= "Subject: $subject\n";
            $logMessage .= "Message: $message\n";
            $logMessage .= "------------------------\n";
            
            error_log($logMessage, 3, '../logs/contact.log');
            
            header('Location: ../../public/contact.php?success=1');
            exit();
        }
    }
    
    public function handleNewsletter() {
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'newsletter') {
            $email = htmlspecialchars($_POST['email']);
            
            // Save to database or send to email service
            error_log("Newsletter subscription: $email\n", 3, '../logs/newsletter.log');
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Subscribed successfully!']);
            exit();
        }
    }
    
    public function trackProgress() {
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'track_progress') {
            $topic = htmlspecialchars($_POST['topic']);
            $progress = intval($_POST['progress']);
            
            if(isset($_SESSION['user_id'])) {
                // Save to database
                // This would be implemented with database connection
                error_log("User {$_SESSION['user_id']} progress on $topic: $progress%\n", 3, '../logs/progress.log');
            }
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit();
        }
    }
}

// Route handling
$controller = new PageController();

if(isset($_POST['action'])) {
    switch($_POST['action']) {
        case 'contact':
            $controller->handleContact();
            break;
        case 'newsletter':
            $controller->handleNewsletter();
            break;
        case 'track_progress':
            $controller->trackProgress();
            break;
    }
}
?>