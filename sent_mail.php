<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $managerEmail = "kurusergei12@gmail.com";
    
    $message = "Заявка из формы обратной связи\n\n";
    $message .= "Имя: " . htmlspecialchars(trim($_POST['form1'])) . "\n";
    $message .= "E-mail: " . htmlspecialchars(trim($_POST['form2'])) . "\n";
    $message .= "Сообщение: " . htmlspecialchars(trim($_POST['form3'])) . "\n";
    
    $headers = "From: webmaster@localhost\r\n";
    $headers .= "Reply-To: " . $_POST['form2'] . "\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    
    $result = mail($managerEmail, 'Заявка с сайта Сайт-визитка', $message, $headers);
    
    if ($result) {
        echo '<script>alert("Письмо отправлено")</script>';
    } else {
        echo '<script>alert("Ошибка отправки! Проверьте настройки почты.")</script>';
    }
    echo '<script>history.back()</script>';
}
?>