<?php
    require_once('phpmailer/class.phpmailer.php'); //library added in download source.
    require_once('phpmailer/class.smtp.php');
    
    $msg  = 'Hello World';
    $subj = 'test mail message';
    $to   = 'victor.esquicha@mediapyme.com';
    $from = 'vesquicha@gmail.com';
    $name = 'My Name';
 
    echo smtpmailer($to,$from, $name ,$subj, $msg);
 
    function smtpmailer($to, $from, $from_name = 'Example.com', $subject, $body, $is_gmail = true)
    {
        global $error;
        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPAuth = true; 
        if($is_gmail)
        {
            $mail->SMTPSecure = 'ssl'; 
            $mail->Host = 'smtp.gmail.com';
            $mail->Port = 465;  
            $mail->Username = 'vesquicha@gmail.com';  
            $mail->Password = 'optimus69';   
        }
        else
        {
            $mail->Host = 'smtp.mail.google.com';
            $mail->Username = 'vesquicha@gmail.com';  
            $mail->Password = 'optimus69';
        }
        $mail->IsHTML(true);
        $mail->From="admin@example.com";
        $mail->FromName="Example.com";
        $mail->Sender=$from; // indicates ReturnPath header
        $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers
        $mail->AddCC('cc@site.com.com', 'CC: to site.com');
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AddAddress($to);
        if(!$mail->Send())
        {
            $error = 'Mail error: '.$mail->ErrorInfo;
            return true;
        }
        else
        {
            $error = 'Message sent!';
            return false;
        }
    }
?>