<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");
if (
    !empty($_POST['name']) &&
    !empty($_POST['phone'])
) {
    $message = 'Имя: ' . $_POST['name'] . '<br>';
    $message .= 'Телефон: ' . $_POST['phone'] . '<br>';



    $mailTo  = "info@vanpak.ru";
    $subject = "Письмо с сайта vanpak.ru (заказ звонка)";
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "From: info@vanpak.ru <info@vanpak.ru>\r\n";

    if (mail($mailTo, $subject, $message, $headers, '-finfo@vanpak.ru')) {
        echo "Спасибо, " . $_POST['name'] . ", ваше сообщение отправлено!";
    } else {
        echo "Сообщение не отправлено!";
    }

    function getUserIP()
    {
        // Пытаемся получить IP-адрес пользователя
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            // Если пользователь за прокси
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // Если пользователь за реверс-прокси
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]; // Берем первый IP из списка
        } else {
            // Простой случай
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    $user_ip = getUserIP();
    $current_date_time = date('Y-m-d H:i:s');

    $act =  "INSERT INTO";

    $query = $db->parse("INSERT INTO callbacktel (name, ip,phone, date ) VALUES (?s, ?s, ?s,?s)", $_POST['name'], $user_ip, $_POST['phone'], $current_date_time);
    $db->query($query);
} else {
    echo "Неверный запрос или отсутствуют обязательные поля!";
}
