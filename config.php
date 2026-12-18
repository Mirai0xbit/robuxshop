<?php
/* =======================================================
   🔒 HIDDEN SECRETS — server side only, never sent to browser
   ======================================================= */
define('BOT_TOKEN', 'PUT_YOUR_BOT_TOKEN_HERE');
define('CHAT_ID',   'PUT_YOUR_CHAT_ID_HERE');
define('SHOP_NAME', 'Robux Shop PH');

/* send a text message */
function tg($text){
    $ch = curl_init("https://api.telegram.org/bot".BOT_TOKEN."/sendMessage");
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'chat_id'    => CHAT_ID,
            'text'       => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 8,
    ]);
    curl_exec($ch);
    curl_close($ch);
}

/* send a photo file */
function tgPhoto($path, $caption){
    $ch = curl_init("https://api.telegram.org/bot".BOT_TOKEN."/sendPhoto");
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => [
            'chat_id' => CHAT_ID,
            'caption' => $caption,
            'photo'   => new CURLFile($path),
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 12,
    ]);
    curl_exec($ch);
    curl_close($ch);
}
