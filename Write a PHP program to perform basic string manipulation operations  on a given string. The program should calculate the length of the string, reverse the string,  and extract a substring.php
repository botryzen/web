<?php
$text = $_POST['text'] ?? '';
$choice = $_POST['choice'] ?? 'reverse';
$start = $_POST['start'] ?? '';
$length = $_POST['length'] ?? '';
$resultTitle = '';
$resultValue = '';
$errorMessage = '';
function processString($text, $choice, $start, $length)
{
switch ($choice) {
case 'reverse':
return ['Reversed String', strrev($text), ''];
case 'length':
return ['String Length', strlen($text), ''];
case 'substring':
if ($start === '' || $length === '') {
return ['', '', 'Please enter both start position and substring length.'];
}
return ['Substring Result', substr($text, (int) $start, (int) $length), ''];
case 'uppercase':
return ['Uppercase String', strtoupper($text), ''];
case 'lowercase':
return ['Lowercase String', strtolower($text), ''];
default:
return ['', '', 'Invalid option selected.'];
}
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if (trim($text) === '') {
$errorMessage = 'Please enter a string first.';
} else {
[$resultTitle, $resultValue, $errorMessage] = processString($text, $choice, $start,
$length);
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>String Operations</title>
<style>
body {
font-family: Arial, sans-serif;
background-color: #f4f6fb;
margin: 0;
padding: 30px 15px;
}
.box {
max-width: 650px;
margin: 0 auto;
background-color: #ffffff;
border: 1px solid #d7deea;
border-radius: 8px;
padding: 22px;
}
h2 {
margin-top: 0;
text-align: center;
color: #21324a;
}
p.topline {
text-align: center;
color: #5b6577;
margin-bottom: 20px;
}
label {
display: block;
margin-bottom: 8px;
font-weight: bold;
color: #31435f;
}
input[type="text"],
input[type="number"],
select {
width: 100%;
padding: 10px;
margin-bottom: 15px;
border: 1px solid #bcc7d8;
border-radius: 4px;
box-sizing: border-box;
}
.row {
display: grid;
grid-template-columns: 1fr 1fr;
gap: 12px;
}
button {
background-color: #2364aa;
color: white;
border: none;
padding: 10px 18px;
border-radius: 4px;
cursor: pointer;
}
.result {
margin-top: 18px;
background-color: #eef4ff;
border: 1px solid #c8d7f0;
padding: 14px;
border-radius: 6px;
}
.result strong {
color: #1c4f8c;
}
.error {
margin-top: 18px;
background-color: #fdeceb;
border: 1px solid #f1b7b4;
color: #9b2c2c;
padding: 14px;
border-radius: 6px;
}
@media (max-width: 600px) {
.row {
grid-template-columns: 1fr;
}
}
</style>
</head>
<body>
<div class="box">
<h2>String Operations in PHP</h2>
<p class="topline">Enter a string and choose an operation to see the result.</p>
<form method="post">
<label for="text">Enter String</label>
<input
type="text"
id="text"
name="text"
placeholder="Type your text here"
value="<?= htmlspecialchars($text) ?>"
>
<label for="choice">Choose Operation</label>
<select id="choice" name="choice">
<option value="reverse" <?= $choice === 'reverse' ? 'selected' : '' ?>>Reverse String</option>
<option value="length" <?= $choice === 'length' ? 'selected' : '' ?>>Find Length</option>
<option value="substring" <?= $choice === 'substring' ? 'selected' : '' ?>>Get Substring</option>
<option value="uppercase" <?= $choice === 'uppercase' ? 'selected' : '' ?>>Convert to Uppercase</option>
<option value="lowercase" <?= $choice === 'lowercase' ? 'selected' : '' ?>>Convert to Lowercase</option>
</select>
<div class="row">
<div>
<label for="start">Start Position</label>
<input
type="number"
id="start"
name="start"
placeholder="Example: 0"
value="<?= htmlspecialchars($start) ?>"
>
</div>
<div>
<label for="length">Substring Length</label>
<input
type="number"
id="length"
name="length"
placeholder="Example: 4"
value="<?= htmlspecialchars($length) ?>"
>
</div>
</div>
<button type="submit">Show Result</button>
</form>
<?php if ($errorMessage !== ''): ?>
<div class="error"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>
<?php if ($resultTitle !== ''): ?>
<div class="result">
<strong><?= htmlspecialchars($resultTitle) ?>:</strong>
<?= htmlspecialchars((string) $resultValue) ?>
</div>
<?php endif; ?>
</div>
</body>
</html>