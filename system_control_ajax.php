<?php
include "db.php";

$cmd=$_POST['cmd'];
$sys=$conn->query("SELECT * FROM system_status WHERE id=1")->fetch_assoc();

if($cmd=='ON'){
  if($sys['fault_status']=='FAULT'){
    echo "FAULT";
    exit;
  }
  $conn->query("UPDATE system_status SET manual_status='ON'");
  logHistory("ON");
  telegram("✅ SYSTEM TURNED ON");
  echo "System ON Successful";
}

if($cmd=='OFF'){
  $conn->query("UPDATE system_status SET manual_status='OFF'");
  logHistory("OFF");
  telegram("❌ SYSTEM TURNED OFF");
  echo "System OFF Successful";
}

function logHistory($state){
 global $conn;
 $conn->query("INSERT INTO system_history(state) VALUES('$state')");
}

function telegram($msg){
 $token="7758419776:AAGykpKqGBHv_2GIv-uQr9V4BlHLVdawfXw";
 $chat_id="-5270751299";
 file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=".urlencode($msg));
}
?>
