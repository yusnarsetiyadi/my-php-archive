<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public function __construct()
    {
        
    }

    public function load()
    {
        $mail = new PHPMailer(true); 
        return $mail;
    }
}
