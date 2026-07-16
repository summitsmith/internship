<?php

if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', 'smtp.gmail.com');
}
if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', 587);
}
if (!defined('SMTP_USERNAME')) {
    define('SMTP_USERNAME', 'ai@umu.ac.ug');
}
if (!defined('SMTP_MAILBOX_PASSWORD')) {
    define('SMTP_MAILBOX_PASSWORD', 'M@il2025');
}
if (!defined('SMTP_PASSWORD')) {
    define('SMTP_PASSWORD', 'ynbgjsxxnlrfspiy');
}
if (!defined('SMTP_FROM_EMAIL')) {
    define('SMTP_FROM_EMAIL', 'ai@umu.ac.ug');
}
if (!defined('SMTP_FROM_NAME')) {
    define('SMTP_FROM_NAME', 'UMU Internship System');
}

if (!function_exists('configureSmtpMailer')) {
    function configureSmtpMailer($mail) {
        if (method_exists($mail, 'isSMTP')) {
            $mail->isSMTP();
        } else {
            $mail->IsSMTP();
        }

        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = 'tls';
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 20;
        $mail->SMTPKeepAlive = false;
        $mail->SMTPAutoTLS = true;
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ),
        );

        if (method_exists($mail, 'setFrom')) {
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        } else {
            $mail->SetFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        }

        return $mail;
    }
}

if (!function_exists('umuEmailSubject')) {
    function umuEmailSubject($subject) {
        $subject = trim((string)$subject);
        $prefix = '[UMU Internship System] ';

        if ($subject === '') {
            return trim($prefix);
        }

        if (stripos($subject, '[UMU Internship System]') === 0) {
            return $subject;
        }

        return $prefix.$subject;
    }
}
