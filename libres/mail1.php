<?php
error_reporting(E_ALL);
$dirbase  = 'http://www.perurecupera.com.pe/syslegal/';
$html     = file_get_contents($dirbase.'aviso_c.php');
$to       = 'abogado1@perurecupera.com.pe';
$email    = 'secretaria@perurecupera.com.pe';
$oculta   = 'ovaleriano@perurecupera.com.pe, destino@perurecupera.com.pe';
gmail($to, $email, $oculta, 'Aviso de Pagos de Contrato', $html);

function gmail($to, $email, $oculta, $subject, $message){
    //path to PHPMailer class
    require_once('phpmailer/class.phpmailer.php');
    // optional, gets called from within class.phpmailer.php if not already loaded
    include("phpmailer/class.smtp.php"); 

    $mail = new PHPMailer();
    $mail->CharSet = "UTF-8";
    // telling the class to use SMTP
    $mail->IsSMTP();
    // enables SMTP debug information (for testing)
    // 1 = errors and messages
    // 2 = messages only
    $mail->SMTPDebug  = 0;
    // enable SMTP authentication
    $mail->SMTPAuth   = true;
    // sets the prefix to the servier
    $mail->SMTPSecure = "ssl";
    // sets GMAIL as the SMTP server
    $mail->Host       = "ns1.sipanserver.com";
    // set the SMTP port for the GMAIL server
    $mail->Port       = 465;
    // GMAIL username
    $mail->Username   = "syslegal@perurecupera.com.pe";
    // GMAIL password
    $mail->Password   = "s10001000";
    //Set reply-to email this is your own email, not the gmail account 
    //used for sending emails
    $mail->IsHTML(true);
    $mail->SetFrom('syslegal@perurecupera.com.pe');
    $mail->FromName = "Sistema SysLegal";
    // Mail Subject
    $mail->Subject    = $subject;

    //Main message
    $mail->MsgHTML($message);

    //Your email, here you will receive the messages from this form. 
    //This must be different from the one you use to send emails, 
    //so we will just pass email from functions arguments
    $mail->AddAddress($to, "");
    $mail->AddCC($email);
    $mail->AddBCC($oculta);
    if(!$mail->Send()) 
    {
        $error = 'Mail error: '.$mail->ErrorInfo;
        echo $error;
        return false;
    } 
    else 
    {
        //successfully sent
        return true;
    }
}
?>