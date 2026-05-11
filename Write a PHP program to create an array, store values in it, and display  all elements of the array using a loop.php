<?php
session_start();
if (!isset($_SESSION['stored_values'])) {
$_SESSION['stored_values'] = [];
}
if (!isset($_SESSION['flash_message'])) {
$_SESSION['flash_message'] = '';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$action = $_POST['action'] ?? '';
if ($action === 'add_item') {
$value = trim($_POST['value'] ?? '');
if ($value !== '') {
$_SESSION['stored_values'][] = $value;
$_SESSION['flash_message'] = 'New value added to the array.';
} else {
$_SESSION['flash_message'] = 'Please enter a value before adding.';
}
}
if ($action === 'remove_item') {
$position = isset($_POST['position']) ? (int) $_POST['position'] : -1;
if (isset($_SESSION['stored_values'][$position])) {
array_splice($_SESSION['stored_values'], $position, 1);
$_SESSION['flash_message'] = 'Selected value removed.';
}
}
if ($action === 'clear_all') {
$_SESSION['stored_values'] = [];
$_SESSION['flash_message'] = 'All values cleared from the array.';
header('Location: ' . $_SERVER['PHP_SELF']);
}
exit;
}
$flashMessage = $_SESSION['flash_message'];
$_SESSION['flash_message'] = '';
$items = $_SESSION['stored_values'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Array List</title>
<style>
body {
font-family: Arial, sans-serif;
background-color: #eef2f7;
margin: 0;
padding: 30px 15px;
}
.wrapper {
max-width: 650px;
margin: 0 auto;
}
.panel {
background-color: #ffffff;
border: 1px solid #d6dce5;
border-radius: 8px;
padding: 20px;
}
h1 {
margin-top: 0;
color: #22334d;
text-align: center;
}
.subtitle {
text-align: center;
color: #5d6b82;
margin-bottom: 20px;
}
.status {
background-color: #e7f4e4;
border: 1px solid #b9d7b1;
color: #245b2a;
padding: 10px;
margin-bottom: 15px;
border-radius: 4px;
}
.toolbar {
display: flex;
gap: 10px;
margin-bottom: 20px;
}
.toolbar input[type="text"] {
flex: 1;
padding: 10px;
border: 1px solid #b9c2cf;
border-radius: 4px;
}
button {
padding: 10px 14px;
border: none;
border-radius: 4px;
cursor: pointer;
}
.add-btn {
background-color: #2f7d32;
color: white;
}
.clear-btn {
background-color: #ffb300;
color: #222;
}
.empty-box {
text-align: center;
padding: 15px;
background-color: #f8f9fb;
border: 1px dashed #bfc8d6;
border-radius: 4px;
color: #6b7280;
}
table {
width: 100%;
border-collapse: collapse;
margin-top: 15px;
}
th,
td {
border: 1px solid #d6dce5;
padding: 10px;
text-align: center;
}
th {
background-color: #dbe7f7;
}
.summary {
margin-top: 18px;
font-weight: bold;
color: #22334d;
}
.delete-btn {
background-color: #d84343;
color: white;
}
.inline-form {
margin: 0;
}
.actions {
margin-top: 18px;
text-align: right;
}
@media (max-width: 640px) {
.toolbar {
flex-direction: column;
}
}
</style>
</head>
<body>
<div class="wrapper">
<div class="panel">
<h1>My Array List</h1>
<p class="subtitle">This page stores values in an array using PHP session.</p>
<?php if ($flashMessage !== ''): ?>
<div class="status"><?= htmlspecialchars($flashMessage) ?></div>
<?php endif; ?>
<form method="post" class="toolbar">
<input type="hidden" name="action" value="add_item">
<input type="text" name="value" placeholder="Enter value">
<button type="submit" class="add-btn">Add Item</button>
</form>
<?php if (empty($items)): ?>
<div class="empty-box">
No values added yet.
</div>
<?php else: ?>
<div class="summary">
Current values stored in the array:
</div>
<table>
<tr>
<th>Index</th>
<th>Value</th>
<th>Delete</th>
</tr>
<?php foreach ($items as $index => $item): ?>
<tr>
<td><?= $index ?></td>
<td><?= htmlspecialchars($item) ?></td>
<td>
<form method="post" class="inline-form">
<input type="hidden" name="action" value="remove_item">
<input type="hidden" name="position" value="<?= $index ?>">
<button type="submit" class="delete-btn">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
<div class="actions">
<form method="post">
<input type="hidden" name="action" value="clear_all">
<button type="submit" class="clear-btn">Clear All</button>
</form>
</div>
<p class="summary">Total items: <?= count($items) ?></p>
<?php endif; ?>
</div>
</div>
</body>
</html>
OUTPUT