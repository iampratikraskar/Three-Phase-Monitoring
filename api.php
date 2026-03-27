<?php
include "db.php";

$action = $_POST['action'] ?? '';
$phase = $_POST['phase'] ?? '';
$fault_type = $_POST['fault_type'] ?? '';
$status = $_POST['status'] ?? '';
$voltage = $_POST['voltage'] ?? '';
$current = $_POST['current'] ?? '';

if ($action == "reading") {
    // Log voltage/current
    $sql = "INSERT INTO phase_readings (phase, voltage, current)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdd", $phase, $voltage, $current);
    $stmt->execute();
    echo "Reading logged for $phase";

} elseif ($action == "fault") {
    if ($status == "Active") {
        $sql = "INSERT INTO fault_logs (phase, fault_type, status, fault_time)
                VALUES (?, ?, 'Active', NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $phase, $fault_type);
        $stmt->execute();
        $conn->query("UPDATE system_status SET fault_status='FAULT'");
        telegram("⚠ FAULT DETECTED\nPhase: $phase\nType: $fault_type");
        echo "⚠️ Fault logged";

    } elseif ($status == "Recovered") {
        $sql = "UPDATE fault_logs
                SET status='Recovered',
                    recovery_time=NOW(),
                    recovery_duration = SEC_TO_TIME(
                        TIMESTAMPDIFF(SECOND, fault_time, NOW())
                    )
                WHERE phase=? AND fault_type=? AND status='Active'
                ORDER BY id DESC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $phase, $fault_type);
        $stmt->execute();
        $conn->query("UPDATE system_status SET fault_status='CLEAR'");
        telegram("✅ SYSTEM RECOVERED\nPhase: $phase\n");
        echo "✅ Fault recovered";
    }
} else {
    echo "Invalid action";
}
function telegram($msg){
 $token="7758419776:AAGykpKqGBHv_2GIv-uQr9V4BlHLVdawfXw";
 $chat_id="-5270751299";
 file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=".urlencode($msg));
}
?>
