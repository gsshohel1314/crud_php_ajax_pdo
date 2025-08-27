<?php
    require 'db.php';

    try {
        $stmt = $conn->prepare("SELECT * FROM Users ORDER BY id DESC");
        $stmt->execute();

        // set the resulting array to associative
        $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $users = $stmt->fetchAll();

        if (count($users) > 0) {
            echo "<table class='table table-bordered'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Registration Date</th><th>Actions</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                echo "<td>" . htmlspecialchars($user['firstname'])." ".htmlspecialchars($user['lastname']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars(date("d M Y, h:i A", strtotime($user["registration_date"]))) . "</td>";
                echo "<td>
                        <button onclick='editUser(" . $user['id'] . ")'>Edit</button>
                        <button onclick='deleteUser(" . $user['id'] . ")'>Delete</button>
                    </td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No users found.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
?>