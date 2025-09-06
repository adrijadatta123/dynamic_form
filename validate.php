<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database credentials
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default
$dbname = "dynamic_form";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $errors = [];

    // Initialize variables
    $name = $email = $password_plain = $mobile = $dept = $hobbies_str = NULL;

    // Name validation
    if (isset($_POST['name'])) {
        $name = trim($_POST['name']);
        if (!preg_match("/^[a-zA-Z ]*$/", $name) || $name === '') {
            $errors[] = "Only letters allowed in Name!";
        }
    }

    // Email validation
    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid Email format!";
        }
    }

    // Password validation
    if (isset($_POST['password'])) {
        $password_plain = $_POST['password'];
        if (strlen($password_plain) < 6) {
            $errors[] = "Password must be at least 6 characters!";
        } else {
            $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
        }
    }

    // Mobile validation (optional field)
    if (isset($_POST['mobile'])) {
        $mobile = trim($_POST['mobile']);
        if (!preg_match("/^[0-9]{10}$/", $mobile)) {
            $errors[] = "Mobile number must be 10 digits!";
        }
    }

    // Dropdown (department)
    if (isset($_POST['dept'])) {
        $dept = trim($_POST['dept']);
    }

    // Checkbox (hobbies)
    if (isset($_POST['hobby']) && is_array($_POST['hobby'])) {
        $hobbies_str = implode(", ", $_POST['hobby']);
    }

    // Show errors if any
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
        echo '<p><a href="index.php">Go Back</a></p>';
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO submissions (name, email, password, mobile, dept, hobbies) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $pwd_to_store = isset($password_hashed) ? $password_hashed : NULL;

        $stmt->bind_param("ssssss", $name, $email, $pwd_to_store, $mobile, $dept, $hobbies_str);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Form Submitted Successfully!</p>";
            echo '<p><a href="index.php">Create Another Form</a></p>';
        } else {
            echo "<p style='color:red;'>Error saving data: " . $stmt->error . "</p>";
            echo '<p><a href="index.php">Go Back</a></p>';
        }

        $stmt->close();
    }
}

$conn->close();
?>
