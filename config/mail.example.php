<?php
/**
 * Configuration Email et fonctions d'envoi
 * COPY THIS FILE TO mail.php AND FILL IN YOUR VALUES
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Installation: composer require phpmailer/phpmailer

function sendEmail($to, $subject, $htmlBody, $textBody = '') {
    try {
        $mail = new PHPMailer(true);
        
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        
        // Paramètres de l'email
        $mail->setFrom(SENDER_EMAIL, SENDER_NAME);
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $htmlBody;
        if ($textBody) {
            $mail->AltBody = $textBody;
        }
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erreur envoi email: ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Envoyer un email de bienvenue avec lien de vérification
 */
function sendVerificationEmail($email, $username, $verification_token, $language = 'fr') {
    $verification_link = SITE_URL . '/api/auth/verify.php?token=' . $verification_token;
    
    if ($language === 'en') {
        $subject = 'Verify your email - ' . SITE_NAME;
        $html = "
            <h2>Welcome to " . SITE_NAME . "!</h2>
            <p>Hello $username,</p>
            <p>Please verify your email address by clicking the link below:</p>
            <p><a href='$verification_link' style='background-color: #0a66c2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; display: inline-block;'>Verify Email</a></p>
            <p>This link will expire in 24 hours.</p>
        ";
    } else {
        $subject = 'Vérifiez votre email - ' . SITE_NAME;
        $html = "
            <h2>Bienvenue sur " . SITE_NAME . "!</h2>
            <p>Bonjour $username,</p>
            <p>Veuillez vérifier votre adresse email en cliquant sur le lien ci-dessous:</p>
            <p><a href='$verification_link' style='background-color: #0a66c2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; display: inline-block;'>Vérifier Email</a></p>
            <p>Ce lien expirera dans 24 heures.</p>
        ";
    }
    
    return sendEmail($email, $subject, $html);
}

/**
 * Envoyer un email de réinitialisation de mot de passe
 */
function sendPasswordResetEmail($email, $username, $reset_token, $language = 'fr') {
    $reset_link = SITE_URL . '/api/auth/reset-password.php?token=' . $reset_token;
    
    if ($language === 'en') {
        $subject = 'Reset your password - ' . SITE_NAME;
        $html = "
            <h2>Password Reset</h2>
            <p>Hello $username,</p>
            <p>Click the link below to reset your password:</p>
            <p><a href='$reset_link' style='background-color: #0a66c2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; display: inline-block;'>Reset Password</a></p>
            <p>This link will expire in 1 hour.</p>
        ";
    } else {
        $subject = 'Réinitialiser votre mot de passe - ' . SITE_NAME;
        $html = "
            <h2>Réinitialisation de mot de passe</h2>
            <p>Bonjour $username,</p>
            <p>Cliquez sur le lien ci-dessous pour réinitialiser votre mot de passe:</p>
            <p><a href='$reset_link' style='background-color: #0a66c2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; display: inline-block;'>Réinitialiser Mot de Passe</a></p>
            <p>Ce lien expirera dans 1 heure.</p>
        ";
    }
    
    return sendEmail($email, $subject, $html);
}
?>
