<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../config/db.php");

// Protect admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $password = $_POST['password'];

    $dbms = $_POST['dbms'];
    $daa = $_POST['daa'];
    $nsa = $_POST['nsa'];
    $web = $_POST['web'];

    $conn->query("INSERT INTO students (student_id, name, course, password, dbms, daa, nsa, web)
                  VALUES ('$student_id', '$name', '$course', '$password', $dbms, $daa, $nsa, $web)");

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body {
            background: linear-gradient(135deg, #0f0f1a, #1a0033);
            font-family: Arial;
            color: white;
            text-align: center;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            background: #111;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(128,0,255,0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            background: #1f1f2e;
            color: white;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 5px #a855f7;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #7e22ce;
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #a855f7;
            transform: scale(1.05);
        }

        .back {
            display: inline-block;
            margin-top: 10px;
            color: #a855f7;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .logo {
            position: fixed !important;
            top: 15px;
            right: 20px;
            z-index: 9999;

            display: flex;
            align-items: center;
            gap: 6px;

            background: rgba(0,0,0,0.4);
            padding: 6px 10px;
            border-radius: 8px;
        }

        .logo img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .logo span {
            font-size: 12px;
            color: #ddd;
        }
    </style>
</head>

<body>

<div class="logo">
    <img src="../images/logo.png">
    <span>Doon University</span>
</div>

<div class="container">
    <h2>Add Student</h2>

    <form method="POST">
        <input type="text" name="student_id" placeholder="Student ID" required>
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="text" name="password" value="password@123" required>

        <h4>Marks</h4>

        <input type="number" name="dbms" placeholder="DBMS" min="0" max="100" required>
        <input type="number" name="daa" placeholder="DAA" min="0" max="100" required>
        <input type="number" name="nsa" placeholder="NSA" min="0" max="100" required>
        <input type="number" name="web" placeholder="Web Dev" min="0" max="100" required>

        <button name="add">Add Student</button>
    </form>

    <a class="back" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>