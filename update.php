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
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
        }
        h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            color: #555;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        select {
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        input[type="text"][readonly] {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }
        input[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            margin-bottom: 15px;
        }
        input[type="submit"]:hover {
            transform: translateY(-2px);
        }
        .cancel-link {
            text-align: center;
            margin-top: 10px;
        }
        .cancel-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .cancel-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update User</h2>
        <form action="update.php" method="post">
            <input type="hidden" name="old_matric" value="<?php echo $row['matric']; ?>">
            
            <label>Matric:</label>
            <input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly>
            
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
            
            <label>Access Level:</label>
            <select name="role" required>
                <option value="student" <?php if($row['role']=="student") echo "selected"; ?>>Student</option>
                <option value="lecturer" <?php if($row['role']=="lecturer") echo "selected"; ?>>Lecturer</option>
            </select>
            
            <input type="submit" name="update" value="Update">
        </form>
        <div class="cancel-link">
            <a href="read.php">Cancel</a>
        </div>
    </div>
</body>
</html>