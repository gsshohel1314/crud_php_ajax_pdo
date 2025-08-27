<?php
    require 'db.php';

    if(isset($_POST['id'])) {
        try{
            $sql = "DELETE FROM Users WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $_POST['id'], PDO::PARAM_INT);
            if ($stmt->execute()) {
                echo "User deleted successfully.";
            } else {
                echo "Failed to delete user.";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Invalid request.";
    }
?>