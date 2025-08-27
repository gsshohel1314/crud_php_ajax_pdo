<?php
    require 'db.php';

    header('Content-Type: application/json'); // force JSON output

    // Validation function
    function validation($fname, $lname, $email, $conn) {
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

        // Duplicate email check
        if (empty($errors)) {
            $unique_check = $conn->prepare("SELECT COUNT(*) FROM Users WHERE email = ?");
            $unique_check->execute([$email]);
            if ($unique_check->fetchColumn() > 0) {
                $errors[] = "Email has already been taken.";
            }
        }

        return $errors;
    }

    $response = ["status" => "error", "errors" => []];

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstname = trim($_POST['firstname'] ?? '');
            $lastname = trim($_POST['lastname'] ?? '');
            $email = trim($_POST['email'] ?? '');

            $errors = validation($firstname, $lastname, $email, $conn);

            if (empty($errors)) {
                $stmt = $conn->prepare(
                    "INSERT INTO Users (firstname, lastname, email, registration_date)
                    VALUES (?, ?, ?, NOW())"
                );
                $stmt->execute([$firstname, $lastname, $email]);

                $response = [
                    "status" => "success",
                    "message" => "New record created successfully"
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