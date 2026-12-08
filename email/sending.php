<?php
require_once __DIR__ . '/../vendor/autoload.php';
include "SMTP.php";
include "Exception.php";
include "PHPMailer.php";

use Dotenv\Dotenv;
use PHPMailer\PHPMailer\PHPMailer;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
$email_app_password = $_ENV['EMAIL_APP_PASSWORD'];

class Email{

    public function send($subject, $content, $receiver_email){

        // Test accounts (like student@uep.test) can't get real emails.
        // Their emails are saved as HTML files in email/outbox, so you can open them in the browser.
        if(str_ends_with($receiver_email, '.test')){
            $folder = __DIR__ . '/outbox';
            if(!is_dir($folder)){
                mkdir($folder);
            }
            $fileName = date('Ymd-His') . '-' . preg_replace('/[^a-z0-9]+/', '-', strtolower($receiver_email . '-' . $subject)) . '.html';
            file_put_contents($folder . '/' . $fileName, '<h3>To: ' . $receiver_email . '<br>Subject: ' . $subject . '</h3>' . $content);
            return true;
        }

        $sender_email = 'dev.mail.darshana@gmail.com';
        global $email_app_password;
        $website_name = 'University Event Portal';
        
        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username =  $sender_email;
        
        $mail->Password = $email_app_password; //$app_password;
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom($sender_email, $website_name);
        $mail->addReplyTo($sender_email, $website_name);
        $mail->addAddress($receiver_email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $bodyContent = $content;
        // $bodyContent .= '';
        $mail->Body    = $bodyContent;

        if(!$mail->send()){
            return false;
        }
        else{
            return true;
        }
    }
}
