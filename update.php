<?php
    require 'db.php';

    header('Content-Type: application/json'); // force JSON output

    // Validation function
    function validation($id, $fname, $lname, $email, $conn) {
        $errors = [];

        // Required
        if (empty($fname)) $errors[]  = "First name field is required.";
        if (empty($lname)) $errors[]  = "Last name field is required.";
        if (empty($email)) $errors[]  = "Email field is required.";

        // Length
        if (!empty($fname) && strlen($fname) < 2) $errors[]  = "First name should be at least 2 characters.";
        if (!empty($lname) && strlen($lname) < 2)  $errors[] = "Last name should be at least 2 characters.";

        // Email format
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Provide a valid email address.";
        }

        // Duplicate email check during update
        if (empty($errors)) {
            $unique_check = $conn->prepare("SELECT COUNT(*) FROM Users WHERE email = ? AND id != ?");
            $unique_check->execute([$email, $id]); // $id হচ্ছে current user এর id
            if ($unique_check->fetchColumn() > 0) {
                $errors[] = "Email has already been taken by another user.";
            }
        }

        return $errors;
    }

    $response = ["status" => "error", "errors" => []];

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = trim($_POST['id'] ?? '');
            $firstname = trim($_POST['firstname'] ?? '');
            $lastname = trim($_POST['lastname'] ?? '');
            $email = trim($_POST['email'] ?? '');

            $errors = validation($id, $firstname, $lastname, $email, $conn);

            if (empty($errors)) {
                // $sql = "UPDATE Users SET firstname = :firstname, lastname = :lastname, email = :email WHERE id = :id";
                // $stmt = $conn->prepare($sql);

                // $stmt->bindParam(':firstname', $_POST['firstname']);
                // $stmt->bindParam(':lastname', $_POST['lastname']);
                // $stmt->bindParam(':email', $_POST['email']);
                // $stmt->bindParam(':id', $_POST['id'], PDO::PARAM_INT);

                // $stmt->execute();

                $sql = "UPDATE Users SET firstname = ?, lastname = ?, email = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$_POST['firstname'], $_POST['lastname'], $_POST['email'], $_POST['id']]);

                $response = [
                    "status" => "success",
                    "message" => "User updated successfully."
                ];
            } else {
                $response["errors"] = $errors;
            }
        }
    } catch (PDOException $e) {
        $response["errors"][] = $e->getMessage();
    }

    echo json_encode($response);
?>