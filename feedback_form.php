<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");
set_error_handler("myErrorHandler");

function myErrorHandler($errno, $errstr, $errfile, $errline)
{
    $filed = $_SERVER['DOCUMENT_ROOT'] ."/feedback_form.log";
    $rez = date("Y-m-d H:i:s") . "\r\n".$errno." ".$errstr . "\r\n".$errline." ".$errfile. "\r\n";
    file_put_contents($filed, $rez, FILE_APPEND);
    

}
    $filed = $_SERVER['DOCUMENT_ROOT'] ."/feedback_form.log";

    file_put_contents($filed, "");


if (
    !empty($_POST['name']) &&
    !empty($_POST['phone'])
) {
    $message = 'Имя: ' . $_POST['name'] . '<br>';
    $message .= 'Телефон: ' . $_POST['phone'] . '<br>';
    $message .= 'Почта: ' . $_POST['email'] . '<br>';

    if (!empty($_POST['question'])) {
        $message .= 'Вопрос: ' . $_POST['question'] . '<br>';
    }
    if (isset($_POST['subscribe'])) {
        $message .= 'Подписка: Да<br>';

                //maharram start send email from site to dashamail
    
        $dashaURL = 'https://api.dashamail.com/?method=lists.add_member&list_id=296285&merge_1='.urlencode($_POST['name']).'&email=' .$_POST['email'] . '&api_key=17dd9c336b6e69e66eabcd66dd4f2392&format=json';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $dashaURL);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        $resultJson = curl_exec($curl);
        curl_close($curl);
        $resultArray = json_decode($resultJson, true);

        file_put_contents($filed, $dashaURL."\r\n".$resultJson,FILE_APPEND);

        //maharram end send email from site to dashamail   

    }

    $mailTo  = "info@vanpak.ru, info@eicom.ru";
    // $mailTo  = "asktask@icloud.com";

    $subject = "Письмо с сайта vanpak.ru";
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

    $query = $db->parse("INSERT INTO callback (name, ip,phone, date, site, email ) VALUES (?s, ?s, ?s,?s, ?s, ?s)", $_POST['name'], $user_ip, $_POST['phone'], $current_date_time, $_POST['question'], $_POST['email']);
    $db->query($query);
} else {
    echo "Неверный запрос или отсутствуют обязательные поля!";
}
