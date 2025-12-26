<?php
require 'db.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    try {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header("Location: delete.php");
        exit;
    } catch (PDOException $e){
        die("Error deleting student".$e->getMessage());
    }
}

try {
    $sql = "SELECT * FROM students";
    $stmt = $pdo->query($sql);
    $students = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error fetching students".$e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Student Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Delete Student Records</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Manage</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= $student['id'] ?></td>
            <td><?= $student['name'] ?></td>
            <td><?= $student['email'] ?></td>
            <td><?= $student['course'] ?></td>
            <td>
                <a href="delete.php?id=<?= $student['id'] ?>"
                    class="delete"
                   onclick="return confirm('Do you want to delete this student permanently?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="index.php">Return Home</a>
</body>
</html>


