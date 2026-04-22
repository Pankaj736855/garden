

<?php
include "../config/config.php";
// Include the PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
$mailsetup=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `to_mail`,`cc_mail`,`bcc_mail`,`fromname` FROM `settings`"));

if(isset($_POST['type'])&&$_POST['type']==1){
    $product_link=(isset($_POST['product_link']))?$_POST['product_link']:'';
    $product_name=(isset($_POST['product_name']))?$_POST['product_name']:'';
    $categorynamehtml="";
    
    $producthtml="";
    if(!empty($product_name)){
        $producthtml .= "<p>Product: $product_name</p>";
    }
    
    $name=(isset($_POST['name']))?$_POST['name']:'';
    $phone=(isset($_POST['phone']))?$_POST['phone']:'';
    $email=(isset($_POST['email']))?$_POST['email']:'';
    $subject=(isset($_POST['subject']))?$_POST['subject'].' - Shiv Shankar Enterprises':'Received a new inquiry';
    $msg=(isset($_POST['message']))?$_POST['message']:'';
   
    if(empty($mailsetup)){
        echo json_encode(array('Code'=>101));
        die;
    }else if(empty($mailsetup['to_mail'])){
        echo json_encode(array('Code'=>101));
        die;
    }
    
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP(); // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through (use your SMTP server)
        $mail->SMTPAuth = true; // Enable SMTP authentication
        $mail->Username = 'enquire.intellistall@gmail.com'; // SMTP username
        $mail->Password = 'qhvkbynlyoosqjze'; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port = 587; // TCP port to connect to
    
        //Recipients
        $mail->setFrom($mailsetup['to_mail'], 'shivshankarenterprises');
        $mail->addAddress($mailsetup['to_mail'], 'Recipient Name'); // Add a recipient
        
        // Add CC and BCC if needed
        $cc = unserialize($mailsetup['cc_mail']);
        $bcc = unserialize($mailsetup['bcc_mail']);
        if(!empty($cc)){
            $ccarr=explode(",",$cc);
            foreach($ccarr as $ccm){
                $mail->addCC($ccm);  // Add a CC email address
            }
        }
        if(!empty($bcc)){
            $bccarr=explode(",",$bcc);
            foreach($bccarr as $bccm){
                $mail->addBCC($bccm); // Add a BCC email address
            }
        }
    
        // Content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $subject; // Use the subject from the form
        $mail->Body    = "$producthtml
                <p>Name: $name<p>
                <p>Phone: $phone<p>
                <p>Email: $email<p>
                <p>Message: $msg<p>"; // Dynamic message body with form data
    
        // Send the email
        $mail->send(); // Send the email
        echo json_encode(array('Code'=>102,'msg'=>'Success'));
        exit;
    } catch (Exception $e) {
        // echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        echo json_encode(array('Code'=>103,'msg'=>'Failed'));
        exit;
    }
    die;
    
    
    $to = $mailsetup['to_mail'];
    // From email address
    if(!empty($mailsetup['fromname'])){
        $from = $mailsetup['fromname'];
    }else{
        $from = "";
    }
    $subject = $subject;
    $message = "$producthtml
                <p>Name: $name<p>
                <p>Phone: $phone<p>
                <p>Email: $email<p>
                <p>Message: $msg<p>";
    $cc = unserialize($mailsetup['cc_mail']);
    $bcc = unserialize($mailsetup['bcc_mail']);
    if(!empty($email)){
        $replyTo = $email;
    }else{
        $replyTo = "no-reply@example.com";
    }
    $headers = "From: $to\r\n";
    $headers .= "Reply-To: $replyTo\r\n";
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: ' . $from . "\r\n";
    if(!empty($cc)){
        $headers .= "CC: $cc\r\n";
    }
    if(!empty($bcc)){
        $headers .= "BCC: $bcc\r\n";
    }
     
    $mail_sent = mail($to, $subject, $message, $headers);
    
    if ($mail_sent) {
        echo json_encode(array('Code'=>102,'msg'=>'Success'));
        exit;
    } else {
        echo json_encode(array('Code'=>103,'msg'=>'Failed'));
        exit;
    }
}

if(isset($_POST['type']) && $_POST['type']==9){

    // form fields
    $mobiles = $_POST['mobiles'];
    $emails  = $_POST['emails'];
    $address = $_POST['address'];

    // update query example
    mysqli_query($conn,"UPDATE settings SET
        mobiles='$mobiles',
        emails='$emails',
        address='$address'
        WHERE id='".$_POST['e_id']."'");

    echo json_encode(['Code'=>218]);
    exit;
}


?>