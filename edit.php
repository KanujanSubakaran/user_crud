<?php
include "includes/header.php";
include "config/db.php";
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid ID");
}
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    die("User not found");
}
?>
<h3>Edit User</h3>
<form method="POST" action="actions/update_user.php">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?=htmlspecialchars($user['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($user['email']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Password (leave blank to keep current)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
<?php include "includes/footer.php"; ?>