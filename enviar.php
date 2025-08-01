<?php
date_default_timezone_set('America/Sao_Paulo');
require_once('src/PHPMailer.php');
require_once('src/SMTP.php');
require_once('src/Exception.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ((isset($_POST['email']) && !empty(trim($_POST['email']))) && (isset($_POST['mensagem']) && !empty(trim($_POST['mensagem'])))) {

    $nome = !empty($_POST['nome']) ? $_POST['nome'] : 'Não informado';
    $email = !empty($_POST['email']);
    $assunto = !empty($_POST['assunto']) ? $_POST['assunto'] : 'Não informado';
    $mensagem = !empty($_POST['mensagem']) ? trim($_POST['mensagem']) : 'Não informado';
    $data = date('d/m/Y H:i:s');

    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'seuemail@gmail.com';
    $mail->Password = 'suasenha';
    $mail->Port = 587;

    $mail->setFrom('seuemail@gmail.com');
    $mail->addAddress('emailprovedor@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = $assunto;
    $mail->Body = "Nome: {$nome}<br>
                    Email: {$email}<br>
                    Mensagem: {$mensagem}<br>
                    Data/hora: {$data}";

    if ($mail->send()) {
        echo 'Email enviado com sucesso.';
    } else {
        echo 'Email não enviado, tente novamente.';
    }
} else {
    echo 'Não enviado: informar o e-mail e a mensagem';
}
