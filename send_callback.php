<?
if (
    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' &&
    !empty($_POST['name']) &&
    !empty($_POST['phone'])
) {
    $message = 'Имя: ' . $_POST['name'] . '<br>';
    $message .= 'Телефон: ' . $_POST['phone'] . '<br>';
    
    if (!empty($_POST['page'])) {
        $message .= 'Страница: ' . $_POST['page'] . '<br>';
    }
    
    $mailTo  = "info@vanpak.ru";
    $subject = "Обратный звонок с сайта";
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "From: info@vanpak.ru <info@vanpak.ru>\r\n";
    
    if (mail($mailTo, $subject, $message, $headers, '-finfo@vanpak.ru')) {
        echo "Спасибо, " . $_POST['name'] . ", мы свяжемся с вами в самое ближайшее время!";
    } else {
        echo "Сообщение не отправлено!";
    }
}
?>