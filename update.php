<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

// Fetch existing data
if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

// Handle Update
if (isset($_POST['update'])) {
    $old_matric = $_POST['old_matric']; // Original matric to identify record
    $name = $_POST['name'];
    $role = $_POST['role'];
    
    // Note: We are not updating password here based on the lab screenshot simplicity
    $sql = "UPDATE users SET name='$name', role='$role' WHERE matric='$old_matric'";

    if ($conn->query($sql) === TRUE) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Update User</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="old_matric" value="<?php echo $row['matric']; ?>">
        
        Matric: <input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly><br><br>
        Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
        Access Level: 
        <select name="role" required>
            <option value="student" <?php if($row['role']=="student") echo "selected"; ?>>Student</option>
            <option value="lecturer" <?php if($row['role']=="lecturer") echo "selected"; ?>>Lecturer</option>
        </select><br><br>
        
        <input type="submit" name="update" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>