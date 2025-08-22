<?php
include "../config/db.php";
include "../includes/header.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    if (empty($name) || empty($email)) {
        $msg = "Name and Email required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email.";
    } else {
        try {
            if (!empty($pass)) {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
                $stmt->execute([$name, $email, $hash, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");
                $stmt->execute([$name, $email, $id]);
            }
            echo "<script>
            Swal.fire('Success','User Updated!','success')
            .then(()=>window.location='../index.php');
            </script>";
            exit;
        } catch (PDOException $e) {
            $msg = $e->getCode() == 23000 ? "Email already exists!" : $e->getMessage();
        }
    }
    echo "<script>
    Swal.fire('Error','$msg','error')
    .then(()=>window.location='../edit.php?id=$id');
    </script>";
}
