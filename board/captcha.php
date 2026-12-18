<?php
    session_start();

    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $captcha = '';

    for ($i = 0; $i < 5; $i++) {
        $captcha .= $chars[random_int(0, strlen($chars) - 1)];
    }

    $_SESSION['captcha'] = $captcha;

    $image = imagecreatetruecolor(85, 40);

    $background = imagecolorallocate($image, 240, 240, 240);
    $textColor = imagecolorallocate($image, 30, 30, 30);

    imagefilledrectangle($image, 0, 0, 85, 40, $background);

    imagestring($image, 5, 17, 12, $captcha, $textColor);
    header('Content-Type: image/png');

    imagepng($image);
    imagedestroy($image);
?>