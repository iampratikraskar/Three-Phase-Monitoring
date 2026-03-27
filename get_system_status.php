<?php
include "db.php";

$res = $conn->query("SELECT manual_status, fault_status FROM system_status WHERE id=1");
$row = $res->fetch_assoc();

echo json_encode($row);
