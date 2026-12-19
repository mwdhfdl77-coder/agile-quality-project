<?php
$conn = mysqli_connect("localhost", "root", "", "testdb");
$username = $_POST['username'];
$password = $_POST['password'];
$stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
if ($row && password_verify($password, $row['password'])) {
    echo "مرحبا " . htmlspecialchars($username);
} else {
    echo "البيانات خطأ";
}
?>
<form method="post">
    <input type="text" name="username">
    <input type="password" name="password">
    <button>دخول</button>
</form>
