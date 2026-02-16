<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../Controller/studentcontroller.php";
$controller = new StudentController();
$controller->save();
$data = $controller->show();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 10px;
    padding: 0;
}

input, button {
    padding: 6px;
    margin-bottom: 6px;
}

button {
    cursor: pointer;
}
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 4px;
}
</style>

<script>

function validateForm() {
    const names = document.forms["studentForm"]["names"].value.trim();
    const marks = document.forms["studentForm"]["marks"].value.trim();
    const age = document.forms["studentForm"]["age"].value.trim();
    const email = document.forms["studentForm"]["email"].value.trim();

    if(!names || !marks || !age || !email) {
        alert("All fields required!");
        return false;
    }
    if(!/^\d+$/.test(marks) || marks < 0 || marks > 100) {
        alert("Marks must be 0-100");
        return false;
    }
    if(!/^\d+$/.test(age) || age < 1 || age > 100) {
        alert("Age must be 1-100");
        return false;
    }
    return true;
}

function onlyNumbers(evt){
    const char = String.fromCharCode(evt.which);
    if(!/[0-9]/.test(char)) evt.preventDefault();
}
</script>
</head>

<body>

<h1>Student Registration</h1>

<form name="studentForm" method="POST" onsubmit="return validateForm()">
    <input type="text" name="names" placeholder="Full Names" required><br>
    <input type="text" name="marks" placeholder="Marks" onkeypress="onlyNumbers(event)" required><br>
    <input type="text" name="age" placeholder="Age" onkeypress="onlyNumbers(event)" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <button name="submit">Add Student</button>
</form>

<h2>Registered Students</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Names</th>
        <th>Marks</th>
        <th>Age</th>
        <th>Email</th>
    </tr>
    <?php while($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['names'] ?></td>
        <td><?= $row['marks'] ?></td>
        <td><?= $row['age'] ?></td>
        <td><?= $row['email'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
