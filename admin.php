<?php
session_start();

$keysFile = "keys.json";
$logFile  = "logs.json";

$data = json_decode(file_get_contents($keysFile), true);
$logs = json_decode(file_get_contents($logFile), true);

/* ================= LOGIN ================= */
if (!isset($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD']=="POST" && $_POST['pass']=="XIRUSMODZTEAM") {
        $_SESSION['admin']=true; header("Location: admin.php"); exit;
    }
    echo "<style>
    body{background:#000;color:#00ffea;font-family:monospace;text-align:center;padding-top:80px}
    input,button{padding:10px;background:#000;border:1px solid #00ffea;color:#00ffea}
    </style>
    <form method='post'>
    <h2>ADMIN LOGIN</h2>
    <input type='password' name='pass'><br><br>
    <button>LOGIN</button>
    </form>"; exit;
}

/* ================= AUTO DELETE EXPIRED (2) ================= */
$data['keys'] = array_values(array_filter($data['keys'], function($k){
    return $k['expire'] > time();
}));

/* ================= CLEANUP (11) ================= */
if(isset($_GET['cleanup'])){
    foreach($data['keys'] as &$k){
        $k['used_devices']=[];
    }
}

/* ================= GENERATE RANDOM KEY ================= */
if(isset($_POST['gen'])){
    $key="XIRUS-".strtoupper(bin2hex(random_bytes(4)))."-RANDOM";
    $new=[
        "key"=>$key,
        "type"=>"RANDOM",
        "expire"=>time()+($_POST['days']*86400),
        "devices"=>$_POST['devices'],
        "used_devices"=>[],
        "ip"=>$_SERVER['REMOTE_ADDR'],
        "country"=>file_get_contents("https://ipapi.co/json/") ? json_decode(file_get_contents("https://ipapi.co/json/"),true)['country_name'] : "Unknown",
        "created"=>date("Y-m-d")
    ];
    $data['keys'][]=$new;

    $logs[]=[
        "key"=>$key,
        "action"=>"CREATED",
        "time"=>date("Y-m-d H:i:s"),
        "ip"=>$new['ip']
    ];
}

/* ================= SAVE ================= */
file_put_contents($keysFile,json_encode($data,JSON_PRETTY_PRINT));
file_put_contents($logFile,json_encode($logs,JSON_PRETTY_PRINT));

/* ================= SEARCH (4) ================= */
$q = $_GET['q'] ?? "";

/* ================= DOWNLOAD TXT (5) ================= */
if(isset($_GET['download'])){
    header("Content-Type:text/plain");
    foreach($data['keys'] as $k) echo $k['key']."\n";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>XIRUS MODZ • RANDOM KEYS</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#050012;color:#00ffee;font-family:Orbitron}
.container{max-width:1200px;margin:auto;padding:20px}
h2{text-align:center;text-shadow:0 0 10px #00ffee}
.top{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
input,button{
    background:#000;border:1px solid #00ffee;color:#00ffee;
    padding:10px;border-radius:8px
}
button:hover{background:#00ffee;color:#000;cursor:pointer}
.box{
    border:1px solid #00ffee;
    padding:12px;border-radius:10px;
    margin:10px 0;background:rgba(0,255,238,0.05)
}
.copy{float:right}
.small{font-size:12px;opacity:.8}
</style>
<script>
function copy(t){
    navigator.clipboard.writeText(t);
    alert("COPIED");
}
</script>
</head>
<body>
<div class="container">

<h2>RANDOM KEYS ADMIN PANEL</h2>

<div class="top">
<form method="post">
<input name="days" placeholder="Days" required>
<input name="devices" placeholder="Devices" required>
<button name="gen">GENERATE</button>
</form>

<form>
<input name="q" placeholder="Search Key">
</form>

<a href="?download=1"><button>DOWNLOAD TXT</button></a>
<a href="?cleanup=1"><button>CLEANUP</button></a>
</div>

<?php foreach($data['keys'] as $k):
if($q && stripos($k['key'],$q)===false) continue;
$remain = $k['expire'] - time();
?>
<div class="box">
<b><?= $k['key'] ?></b>
<button class="copy" onclick="copy('<?= $k['key'] ?>')">COPY</button>
<div class="small">
Devices: <?= count($k['used_devices']) ?>/<?= $k['devices'] ?><br>
Remaining: <?= floor($remain/3600) ?> hrs<br> <!-- (10) -->
IP: <?= $k['ip'] ?> | <?= $k['country'] ?><br> <!-- (9) -->
</div>

<?php if($k['used_devices']): ?>
<hr>
<b>DEVICES:</b>
<ul>
<?php foreach($k['used_devices'] as $d): ?>
<li><?= $d ?></li> <!-- (6) -->
<?php endforeach; ?>
</ul>
<?php endif; ?>
</div>
<?php endforeach; ?>

<h3>USAGE LOGS</h3> <!-- (14) -->
<?php foreach(array_reverse($logs) as $l): ?>
<div class="box small">
<?= $l['time'] ?> | <?= $l['action'] ?> | <?= $l['key'] ?> | <?= $l['ip'] ?>
</div>
<?php endforeach; ?>

</div>
</body>
</html>
