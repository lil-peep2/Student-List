<?php require 'db.php'; 

if(isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_GET['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    try{
        $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $course, $id]);
        header("Location: update.php");
        exit;
    }catch (PDOException $e){
        die("Error updating student".$e->getMessage());
    }
}

$editStudent = null;

if(isset($_GET['id'])) {
    try{
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $editStudent = $stmt->fetch();
    }catch(PDOException $e){
        die("Error fetching student".$e->getMessage());
    }
}

try{
    $sql = "SELECT * FROM students";
    $stmt = $pdo->query($sql);
    $students = $stmt->fetchAll();
}catch (PDOException $e) {
    die("Error fetching students".$e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Students Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Update Student Dataset</h1>

    <?php if ($editStudent): ?>
    <h2>Edit Student ID: <?= $editStudent['id'] ?></h2>
    <form method="POST">
        Name: <input type="text" name="name" value="<?= $editStudent['name'] ?>" required>
        Email: <input type="email" name="email" value="<?= $editStudent['email'] ?>">
        Course: <input type="text" name="course" value="<?= $editStudent['course'] ?>">
        <button type="submit">Update</button>
    </form>
    <?php endif; ?>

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
                <a href="update.php?id=<?= $student['id'] ?>" class="edit">Edit</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="index.php">Return Home</a>
</body>
</html>
