<?php

namespace App\Mailers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CustomMailer
{
    protected $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);

        // SMTP CONFIG
        $this->mail->isSMTP();
        $this->mail->Host       = env('MAIL_HOST');
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = env('MAIL_USERNAME');
        $this->mail->Password   = env('MAIL_PASSWORD');
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port       = env('MAIL_PORT', 587);

        $this->mail->isHTML(true);
        $this->mail->SMTPDebug = 0;
    }

    public function sendMail($to, $subject, $view, $data = [])
    {
        try {
            // Load Blade HTML
            $html = view($view, $data)->render();

            $this->mail->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            $this->mail->addAddress($to);

            $this->mail->Subject = $subject;
            $this->mail->Body    = $html;

            return $this->mail->send();

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
