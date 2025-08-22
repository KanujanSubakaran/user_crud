<?php
include "../config/db.php";
include "../includes/header.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    if (empty($name) || empty($email) || empty($pass)) {
        $msg = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email format.";
    } else {
        try {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script> 
            Swal.fire('Success','User Added Successfully!','success')
            .then(()=>window.location='../index.php');
            </script>";
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate email
                $msg = "Email already exists!";
            } else {
                $msg = "Error: " . $e->getMessage();
            }
        }
    }
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
    Swal.fire('Error', '$msg', 'error')
    .then(()=>window.location='../add.php');
    </script>";
}
?>