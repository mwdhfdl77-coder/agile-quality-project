<?php
$conn = mysqli_connect("localhost", "root", "", "school");
$username = $_POST['username'];
$password = $_POST['password'];
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "مرحبا " . $username;
} else {
    echo "خطأ في البيانات";
}
?>
<form method="post">
  <input type="text" name="username">
  <input type="password" name="password">
  <button>دخول</button>
</form>
