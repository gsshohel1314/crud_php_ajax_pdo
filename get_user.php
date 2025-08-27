<?php
    require 'db.php';

    if (isset($_GET['id'])) {
        try {
            $sql = "SELECT * FROM Users WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
            if ($stmt->execute()) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                echo json_encode($user);
            } else {
                echo "Failed to fetching user.";
            }
        } catch (PDOException $e) {
            echo json_encode(["error" => $e->getMessage()]);
        }
    } else {
        echo "Invalid request.";
    }
?>