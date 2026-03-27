<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];

// Fetch system status
$sys = $conn->query("SELECT * FROM system_status WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>3-Phase Power Monitoring</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:15px;
}
h1,h2 { text-align:center; }

table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
    margin-bottom:25px;
}
th,td {
    border:1px solid #ccc;
    padding:8px;
    text-align:center;
}
th {
    background:#007bff;
    color:white;
}

button {
    padding:12px 18px;
    font-size:16px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    margin:5px;
}

.btn-on { background:#28a745; color:white; }
.btn-off { background:#dc3545; color:white; }

.active { color:red; font-weight:bold; }
.recovered { color:green; font-weight:bold; }

/* Toast */
#toast {
    position:fixed;
    bottom:20px;
    right:20px;
    background:#333;
    color:white;
    padding:15px 20px;
    border-radius:6px;
    display:none;
    z-index:9999;
}
</style>
</head>

<body>

<h1>⚙️ Three-Phase Monitoring system</h1>
<div style="text-align:right; margin-bottom:15px;">
  <form action="logout.php" method="post" style="display:inline;">
    <button type="submit"
      style="
        background:#dc3545;
        color:white;
        border:none;
        padding:6px 14px;
        border-radius:4px;
        cursor:pointer;
      ">
      🚪 Logout
    </button>
  </form>
</div>

<h2>
System Status :
<?php
if ($sys['manual_status']=='OFF' || $sys['fault_status']=='FAULT') {
    echo "<span style='color:red;font-weight:bold'>OFF</span>";
} else {
    echo "<span style='color:green;font-weight:bold'>ON</span>";
}
?>
</h2>

<!-- ADMIN CONTROLS -->
<?php if ($role=='admin'): ?>
<div style="text-align:center;margin-bottom:20px;">
    <button class="btn-on" onclick="systemControl('ON')">SYSTEM ON</button>
    <button class="btn-off" onclick="systemControl('OFF')">SYSTEM OFF</button>
</div>
<?php endif; ?>

<!-- LATEST PHASE READINGS -->
<h2>📈 Latest Phase Readings</h2>
<table>
<tr>
    <th>Phase</th><th>Voltage (V)</th><th>Current (A)</th><th>Time</th>
</tr>
<?php
$sql = "
SELECT r1.phase,r1.voltage,r1.current,
CONVERT_TZ(r1.recorded_at,'+00:00','+05:30') AS recorded_at
FROM phase_readings r1
INNER JOIN (
    SELECT phase, MAX(recorded_at) latest
    FROM phase_readings GROUP BY phase
) r2 ON r1.phase=r2.phase AND r1.recorded_at=r2.latest
ORDER BY r1.phase";
$res=$conn->query($sql);
if($res->num_rows){
while($r=$res->fetch_assoc()){
    $style='';
    if($r['voltage']>250) $style="style='color:red;font-weight:bold'";
    elseif($r['voltage']<190) $style="style='color:orange;font-weight:bold'";
    echo "<tr>
        <td>{$r['phase']}</td>
        <td $style>{$r['voltage']}</td>
        <td>{$r['current']}</td>
        <td>{$r['recorded_at']}</td>
    </tr>";
}}
else echo "<tr><td colspan='4'>No Data</td></tr>";
?>
</table>
<div style="text-align:right; margin-bottom:10px;"> <a href="export_faults_excel.php"> <button style=" padding:8px 15px; background:#28a745; color:white; border:none; cursor:pointer; font-size:14px; "> ⬇ Export Fault Logs to Excel </button> </a> </div>
<!-- FAULT LOGS -->
<h2>⚡ Fault Logs</h2>
<table>
<tr>
<th>ID</th><th>Phase</th><th>Fault Type</th>
<th>Status</th><th>Fault Time</th><th>Recovery Time</th><th>Duration</th>
</tr>
<?php
$sql="
SELECT id,phase,fault_type,status,
CONVERT_TZ(fault_time,'+00:00','+05:30') fault_time,
CONVERT_TZ(recovery_time,'+00:00','+05:30') recovery_time,
SEC_TO_TIME(TIMESTAMPDIFF(SECOND,fault_time,
IFNULL(recovery_time,NOW()))) duration
FROM fault_logs ORDER BY id DESC LIMIT 30";
$res=$conn->query($sql);
if($res->num_rows){
while($r=$res->fetch_assoc()){
$cls=strtolower($r['status']);
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['phase']}</td>
<td>{$r['fault_type']}</td>
<td class='$cls'>{$r['status']}</td>
<td>{$r['fault_time']}</td>
<td>{$r['recovery_time']}</td>
<td>{$r['duration']}</td>
</tr>";
}}
else echo "<tr><td colspan='7'>No Faults</td></tr>";
?>
</table>

<!-- SYSTEM HISTORY -->
<h2>📊 System ON / OFF History</h2>
<table>
<tr><th>ID</th><th>Status</th><th>Time</th></tr>
<?php
$res=$conn->query("SELECT * FROM system_history ORDER BY id DESC LIMIT 20");
while($r=$res->fetch_assoc()){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['state']}</td>
<td>{$r['time']}</td>
</tr>";
}
?>
</table>

<!-- TOAST -->
<div id="toast"></div>

<script>
function showToast(msg,color='green'){
 let t=document.getElementById('toast');
 t.style.background=color;
 t.innerHTML=msg;
 t.style.display='block';
 setTimeout(()=>t.style.display='none',5000);
}

function systemControl(cmd){
 fetch('system_control_ajax.php',{
  method:'POST',
  headers:{'Content-Type':'application/x-www-form-urlencoded'},
  body:'cmd='+cmd
 })
 .then(res=>res.text())
 .then(data=>{
    if(data==='FAULT'){
        showToast("⚠ Fault Active! Cannot turn ON","red");
    } else {
        showToast(data,"green");
        setTimeout(()=>location.reload(),5000);
    }
 });
}

// auto refresh every 10 sec
setInterval(()=>location.reload(),10000);
</script>

</body>
</html>
