<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head><title>User List</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th> <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["matric"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["role"] . "</td>";
                echo "<td>
                        <a href='update.php?matric=" . $row["matric"] . "'>Update</a> |
                        <a href='delete.php?matric=" . $row["matric"] . "'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        ?>
    </table>
</body>
</html>