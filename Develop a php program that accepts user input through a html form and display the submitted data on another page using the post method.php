<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"]))
{
$_SESSION["submitted_data"] = [
"name" => htmlspecialchars($_POST["name"]),
"email" => htmlspecialchars($_POST["email"]),
"course" => htmlspecialchars($_POST["course"]),
"city" => htmlspecialchars($_POST["city"])
];
}
header("Location: " . $_SERVER["PHP_SELF"], true, 303);
exit;
$submittedData = $_SESSION["submitted_data"] ?? null;
unset($_SESSION["submitted_data"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<metaname="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration - POST Method</title>
<style>
body {
font-family: Verdana, Geneva, Tahoma, sans-serif;
background: #f4f8fb;
margin: 0;
padding: 30px;
}
.container {
max-width: 700px;
margin: 0 auto;
background: #ffffff;
padding: 24px;
border-radius: 12px;
box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}
h1, h2 {
text-align: center;
color: #1f4e79;
}
table {
width: 100%;
border-collapse: collapse;
margin-top: 20px;
}
td {
padding: 10px;
}
input[type="text"],
input[type="email"] {
width: 100%;
padding: 10px;
border: 1px solid #b7c9d6;
border-radius: 6px;
box-sizing: border-box;
}
input[type="submit"] {
background: #1f4e79;
color: #ffffff;
border: none;
padding: 10px 18px;
border-radius: 6px;
cursor: pointer;
}
input[type="submit"]:hover {
background: #163a5a;
}
.result {
margin-top: 28px;
padding: 18px;
background: #eef6ff;
border-left: 5px solid #1f4e79;
border-radius: 8px;
}
.result p {
margin: 8px 0;
font-size: 16px;
}
</style>
</head>
<body>
<div class="container">
<h1>Student Registration Form</h1>
<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
<table>
<tr>
<td><strong>Student Name</strong></td>
<td><input type="text" name="name" placeholder="Enter your name" required></td>
</tr>
<tr>
<td><strong>Email Address</strong></td>
<td><input type="email" name="email" placeholder="Enter your email" required></td>
</tr>
<tr>
<td><strong>Course</strong></td>
<td><input type="text" name="course" placeholder="Enter your course" required></td>
</tr>
<tr>
<td><strong>City</strong></td>
<td><input type="text" name="city" placeholder="Enter your city" required></td>
</tr>
<tr>
<td colspan="2" style="text-align: center;">
<input type="submit" name="submit" value="Submit Details">
</td>
</tr>
</table>
</form>
<?php if ($submittedData) { ?>
<div class="result">
<h2>Submitted Information</h2>
<p><strong>Name:</strong> <?php echo $submittedData["name"]; ?></p> <strong>Email:</strong> <?php echo $submittedData["email"]; ?></p> <p>
<strong>Course:</strong> <?php echo $submittedData["course"]; ?></p> <p>
<p>
<strong>City:</strong> <?php echo $submittedData["city"]; ?></p>
</div>
<?php } ?>
</div>
</body>
</html>