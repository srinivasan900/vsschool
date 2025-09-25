<?php
//Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//required files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'srinivasanwebtech@gmail.com'; // your Gmail
    $mail->Password   = 'wuxqhyruqdadbxwg';            // your App password
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;
    // $mail->SMTPDebug = 2; // enable only for debugging

    //Recipients
    $mail->setFrom($mail->Username, 'v.s primary school');
    $mail->addAddress($_POST["email"], $_POST["studentname"]);

    // Generate credentials
    $otp      = rand(100000, 999999);
    $username = $_POST['studentname'] . rand(111, 999);
    $password = rand(100000, 999999);
    $studentname = $_POST['studentname'];
    $date = $_POST['date'];
    $phone = $_POST['cell'];
    $class = $_POST['class'];

    // Save credentials in DB safely
    $conn = new mysqli("localhost", "root", "", "departmentdb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO user (username,name,dob,phone,password,class) VALUES ('$username','$studentname','$date','$phone','$password','$class')";
    $resultSql = $conn->query($sql);    
    // Email content
    $mail->isHTML(true);
    $mail->Subject = "Your application successfully applied";
    $mail->Body = "
        <h2>Application Confirmation</h2>
        <p>Dear {$_POST['studentname']},</p>
        
        <p>V.S Primary School is happy to inform you that <strong>your application has been successfully applied</strong>.</p>
        <p>We will review your application and get back to you shortly.</p><br><br>
        
        <p><strong>Your Username:</strong> {$username}</p>
        <p><strong>Your Password:</strong> {$password}</p>
        <p>Use these credentials to log in next time.</p>
        
        <p>Best regards,</p>
        <p><strong>Principal<br>
        V.S Primary School</strong></p>
    ";
    
    $mail->send();
    echo "<script>alert('Message was sent successfully!');
    setTimeout(function()
    {
    window.location.href='login.php';
    },2000);
    </script>";
    //header('Location:login.php');
    //echo "<script>alert('Message was sent successfully!');</script>";

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
