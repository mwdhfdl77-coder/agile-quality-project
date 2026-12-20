<?php
function login($username, $password) {
    if (empty($username) || empty($password)) {
        return false;
    }
    return $username === "admin" && $password === "123456";
}
function displayUser($name) {
    return htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $conn = mysqli_connect("localhost", "root", "", "mydb");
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
        echo "خطأ البيانات";
    }
}
?>
<form method="post">
    <input type="text" name="username">
    <input type="password" name="password">
    <button>دخول</button>
</form>
