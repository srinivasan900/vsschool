<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require __DIR__ . '/vendor/autoload.php'; // For Twilio

// OTP generate
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;

// Get inputs
$mobile = $_POST['mobile'] ?? '';
$email  = $_POST['email'] ?? '';

// ✅ Send OTP via Email if email provided
if (!empty($email)) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASS');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($mail->Username, 'Techbinos Services');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Your OTP Code";
        $mail->Body    = "Your OTP code is <b>{$otp}</b>";

        $mail->send();
        echo "OTP sent to email";
        exit;
    } catch (Exception $e) {
        echo "Email error: {$mail->ErrorInfo}";
        exit;
    }
}

// ✅ Send OTP via SMS if mobile provided
if (!empty($mobile)) {
    use Twilio\Rest\Client;
    $sid    = getenv('TWILIO_SID');
    $token  = getenv('TWILIO_TOKEN');
    $twilio = new Client($sid, $token);

    $twilio->messages->create(
        "+91{$mobile}",
        [
            "from" => getenv('TWILIO_NUMBER'),
            "body" => "Your OTP is {$otp}"
        ]
    );
    echo "OTP sent to mobile";
    exit;
}
?>

<?php
session_start();
if ($_POST['otp'] == $_SESSION['otp']) {
    echo "OTP Verified Successfully ✅";
} else {
    echo "Invalid OTP ❌";
}
?>
