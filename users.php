<?php
require "db_connection.php";
$sql = "SELECT id, name, email FROM users";
$result = $con->query($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Records</title>
</head>

<body>
<<<<<<< HEAD
    <h1>User Records</h1> <?php
                            if ($result->num_rows > 0) {
                                // Start the table
                                echo "<table border='1'>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
        </tr>";

                                // Output data of each row
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
          <td>" . $row["id"] . "</td>
          <td>" . $row["name"] . "</td>
          <td>" . $row["email"] . "</td>
         </tr>";
                                }
                                echo "</table>";
                            } else {
                                echo "No users found.";
                            }
                            ?>
=======
    <h1>User Records</h1>
    <?php
    if ($result->num_rows > 0) {
        // Start the table
        echo "<table border='1'>
                <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                </tr>";
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["name"] . "</td>
                <td>" . $row["email"] . "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "No users found.";
    }
    ?>
>>>>>>> ac9e2f4e89a172f1b2d639f58c0b727aba9f6d25
</body>

</html>