<?php
include "db.php";

$cmd = $_POST['cmd'] ?? '';

if ($cmd == "OFF") {
    $conn->query("UPDATE system_status SET manual_status='OFF'");
    echo "✅ System turned OFF successfully";
    exit;
}

if ($cmd == "ON") {
    $row = $conn->query("SELECT fault_status FROM system_status WHERE id=1")->fetch_assoc();

    if ($row['fault_status'] == 'FAULT') {
        echo "❌ Cannot turn ON – Fault is active";
        exit;
    }

    $conn->query("UPDATE system_status SET manual_status='ON'");
    echo "✅ System turned ON successfully";
    exit;
}

echo "❌ Invalid command";
