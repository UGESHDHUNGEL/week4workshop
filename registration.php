<?php
$nameErr = $emailErr = $passwordErr = $confirmErr = $fileErr = "";
$name = $email = "";

$file = "users.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['name'])) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST['name']);
    }

    if (empty($_POST['email'])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST['password'])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST['password'];
        if (strlen($password) < 6) {
            $passwordErr = "Password must be at least 6 characters";
        } 
    }

    if (empty($_POST['confirm_password'])) {
        $confirmErr = "Please confirm your password";
    } else {
        $confirm_password = $_POST['confirm_password'];
        if (!empty($password) && $password !== $confirm_password) {
            $confirmErr = "Passwords do not match";
        }
    }

    if ($nameErr == "" && $emailErr == "" && $passwordErr == "" && $confirmErr == "") {
        try {
            $users = json_decode(file_get_contents($file), true);
            $emailExists = false;
            foreach ($users as $user) {
                if ($user['email'] === $email) {
                    $emailExists = true;
                    break;
                }
            }
            if ($emailExists) {
                $emailErr = "This email is already registered!";
            } else {
                $newUser = [
                    "name" => $name,
                    "email" => $email,
                    "password" => password_hash($password, PASSWORD_DEFAULT)
                ];
                $users[] = $newUser;
                if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
                    $fileErr = "Error saving user data. Please try again.";
                } else {
                    echo "<div style='color:green;'>User registered successfully!</div>";
                    $name = $email = "";
                }
            }
        } catch (Exception $e) {
            $fileErr = "An error occurred: " . $e->getMessage();
        }
    }
}
?>
