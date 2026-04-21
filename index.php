php
<?php
require 'vendor/autoload.php'; // Composer сам подключит и Dompdf, и PHPMailer

use Dompdf\Dompdf;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. Создаем HTML-шаблон вашего сертификата или счета
$html = '
<style>
    body { font-family: DejaVu Sans, sans-serif; } /* Чтобы работал русский язык */
    .header { color: navy; text-align: center; font-size: 24px; }
    .content { margin-top: 20px; border: 1px solid #ccc; padding: 10px; }
</style>
<div class="header">Сертификат участника</div>
<div class="content">
    Настоящим подтверждается, что <b>Иван Иванов</b> успешно прошел курс.
</div>';

// 2. Генерируем PDF в память
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$pdfOutput = $dompdf->output(); // Получаем PDF как строку данных

// 3. Отправляем через PHPMailer
$mail = new PHPMailer(true);

try {
$mail->Host       = '://gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'urijgrekov42@gmail.com';
$mail->Password   = 'seft rkdp dnka rhmm'; 
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Поменяли на STARTTLS
$mail->Port       = 587;  
    $mail->setFrom('urijgrekov42@gmail.com', 'Ваш Сервис');
    $mail->addAddress('obobaigigi5@gmail.com');

    // ПРИКРЕПЛЯЕМ PDF ИЗ ПАМЯТИ (переменной)
    $mail->addStringAttachment($pdfOutput, 'Certificate.pdf');

    $mail->isHTML(true);
    $mail->Subject = 'Ваш документ готов';
    $mail->Body    = 'Здравствуйте! Ваш сертификат во вложении.';

    $mail->send();
    echo 'Письмо отправлено!';
} catch (Exception $e) {
    echo "Ошибка: {$mail->ErrorInfo}";
    $mail->SMTPDebug = 2;
}