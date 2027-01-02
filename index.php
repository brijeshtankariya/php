
<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM student");
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD Demo</title>
</head>
<body>

<h2>Student Registration</h2>

<form action="insert.php" method="POST">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Course:
    <input type="text" name="course" required>
    <br><br>

    <button type="submit">Add Student</button>

</form>

<hr>

<h2>Student Records</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?=$row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['course'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>
