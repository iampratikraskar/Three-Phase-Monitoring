<?php
include "db.php";

/* Set headers for Excel download */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=fault_logs_" . date("Y-m-d") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

/* Column headers */
echo "ID\tPhase\tFault Type\tStatus\tFault Time\tRecovery Time\tDuration (min)\n";

/* Fetch fault logs */
$sql = "SELECT * FROM fault_logs ORDER BY id DESC";
$res = $conn->query($sql);

if ($res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        echo $r['id'] . "\t" .
             $r['phase'] . "\t" .
             $r['fault_type'] . "\t" .
             $r['status'] . "\t" .
             $r['fault_time'] . "\t" .
             $r['recovery_time'] . "\t" .
             $r['recovery_duration'] . "\n";
    }
}
exit;
?>
