<?php
include "../config/db.php";
include "../includes/header.php";
$id = $_GET['id'] ?? null;
if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        echo "<script>
        Swal.fire('Deleted','User removed!','success')
        .then(()=>window.location='../index.php');
        </script>";
    } catch (PDOException $e) {
        echo "<script>
        Swal.fire('Error','Could not delete user','error')
        .then(()=>window.location='../index.php');
        </script>";
    }
}
