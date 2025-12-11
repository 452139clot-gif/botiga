<?php

namespace App\Classes;

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function enviarCorreu(string $destinatari, string $assumpte, string $cos): bool
    {
        // TODO: Implementar PHPMailer real
        // $mail = new PHPMailer(true);
        // ... configuració SMTP ...

        // Simulació
        error_log("Simulació enviament correu a: $destinatari | Assumpte: $assumpte");
        return true;
    }
}
