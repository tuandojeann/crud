<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <link rel="stylesheet" href="style.css";>
</head>
<h2>Student List</h2>
<body>
    <div style="text-align: center;">
        <a href="create.php" class="add-btn">+ Add student</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        <?php
        $result =$conn->query("SELECT * FROM students");
        while($row=$result->fetch_assoc()):
        ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['course'] ?></td>
            <td>
                <a href="update.php?id=<?= $row['id']?>" class ="action-btn edit">Edit</a>
                <a href="delete.php?id=<?= $row['id']?>" class ="action-btn delete" onclick="return confirm('delete this student')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
 </table>       
</body>
</html>