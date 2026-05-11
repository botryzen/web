<?php
date_default_timezone_set('Asia/Kolkata');
$currentDate = date("d F Y");
$currentTime = date("h:i:s A");
$currentDay = date("l");
$monthName = date("F");
$yearNumber = date("Y");
$greeting = "Welcome";
$hour = date("H");
if ($hour < 12) {
$session = "Good Morning";
} elseif ($hour < 17) {
$session = "Good Afternoon";
} else {
$session = "Good Evening";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Date and Time Display</title>
<style>
body {
margin: 0;
font-family: Georgia, "Times New Roman", serif;
background: linear-gradient(135deg, #f6efe5, #dbeafe);
min-height: 100vh;
display: flex;
align-items: center;
justify-content: center;
}
.card {
width: 420px;
max-width: 90%;
background: #ffffff;
border-radius: 18px;
padding: 28px;
box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
text-align: center;
}
h1 {
margin: 0 0 8px;
color: #0f172a;
font-size: 32px;
}
h2 {
margin: 0 0 22px;
color: #92400e;
font-size: 22px;
font-weight: normal;
}
.info-box {
background: #f8fafc;
border: 1px solid #dbeafe;
border-radius: 12px;
padding: 14px;
margin-bottom: 12px;
text-align: left;
}
.label {
font-weight: bold;
color: #1e3a8a;
}
.clock {
font-size: 28px;
color: #b91c1c;
font-weight: bold;
letter-spacing: 1px;
}
</style>
</head>
<body>
<div class="card">
<h1><?php echo $greeting; ?>!</h1>
<h2><?php echo $session; ?></h2>
<div class="info-box">
<span class="label">Current Date:</span>
<?php echo $currentDate; ?>
</div>
<div class="info-box">
<span class="label">Current Time:</span>
<span class="clock" id="liveTime"><?php echo $currentTime; ?></span>
</div>
<div class="info-box">
<span class="label">Today:</span>
<?php echo $currentDay; ?>
</div>
<div class="info-box">
<span class="label">Month:</span>
<?php echo $monthName; ?>
</div>
<div class="info-box">
<span class="label">Year:</span>
<?php echo $yearNumber; ?>
</div>
</div>
<script>
function addZero(value) {
return String(value).padStart(2, '0');
}
function updateClock() {
const now = new Date();
let hours = now.getHours();
const minutes = now.getMinutes();
const seconds = now.getSeconds();
const meridian = hours >= 12 ? 'PM' : 'AM';
hours = hours % 12 || 12;
document.getElementById('liveTime').textContent =
addZero(hours) + ':' + addZero(minutes) + ':' + addZero(seconds) + ' ' + meridian;
}
updateClock();
setInterval(updateClock, 1000);
</script>
</body>
</html>