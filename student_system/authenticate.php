<?php
session_start();
include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['user_id'];
    $password = $_POST['password'];
    $role = $_POST['role'];

} else {
    die("Access Denied");
}
?>
<?php
include("config/db.php");

$id = $_POST['user_id'];
$password = $_POST['password'];
$role = $_POST['role'];

if ($role == "student") {

    $sql = "SELECT * FROM students WHERE student_id='$id' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['student_id'] = $id;
        $_SESSION['role'] = "student";
        header("Location: student/dashboard.php");
    } else {
        echo "Invalid Student Login";
    }

} else if ($role == "admin") {

    $sql = "SELECT * FROM admin WHERE username='$id' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $id;
        $_SESSION['role'] = "admin";
        header("Location: admin/dashboard.php");
    } else {
        echo "Invalid Admin Login";
    }
}
?>