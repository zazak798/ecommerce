<?php 

namespace Hcode;

use Rain\Tpl;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer {

    private $mail;

    const NAME_FROM = "Hcode Store";

    public function __construct($toAdress, $toName, $subject, $tplName, $data = array()) 
    {

        $config = array(
            "tpl_dir"       => $_SERVER["DOCUMENT_ROOT"]."/views/email/",
            "cache_dir"     => $_SERVER["DOCUMENT_ROOT"]."/views-cache/",
            "debug"         => false 
        );

	    Tpl::configure( $config );

        $tpl = new Tpl;

        foreach ($data as $key => $value) {
            $tpl->assign($key, $value);
        }

        $html = $tpl->draw($tplName, true);

        $this->mail = new PHPMailer(true);

        try {
            $this->mail->isSMTP();
            $this->mail->SMTPDebug = 0;
            $this->mail->Host       = 'smtp.gmail.com';
            $this->mail->Port       = 465;
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $this->mail->SMTPAuth   = true;
            $this->mail->CharSet    = 'UTF-8'; // evita problemas com acentos

            $this->mail->Username = $_ENV['MAIL_USERNAME'];
            $this->mail->Password = $_ENV['MAIL_PASSWORD']; // Senha de App

            $this->mail->setFrom($this->mail->Username, Mailer::NAME_FROM);
            $this->mail->addAddress($toAdress, $toName);

            $this->mail->Subject = $subject;
            $this->mail->msgHTML($html);
            $this->mail->AltBody = 'Esta é a versão em texto puro para clientes sem suporte a HTML.';

        } catch (Exception $e) {
            throw new \Exception($this->mail->ErrorInfo);
        }
    }
    
    public function send() 
    {

        return $this->mail->send();

    }    
}

?>