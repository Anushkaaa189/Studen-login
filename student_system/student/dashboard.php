<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['student_id'];

$result = $conn->query("SELECT * FROM students WHERE student_id='$id'");
$row = $result->fetch_assoc();

// Calculate total and percentage
$total = $row['dbms'] + $row['daa'] + $row['nsa'] + $row['web'];
$percentage = $total / 4;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background: linear-gradient(135deg, #0f0f1a, #1a0033);
            font-family: Arial;
            color: white;
            text-align: center;
        }

        .container {
            width: 60%;
            margin: 50px auto;
            background: #111;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(128,0,255,0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #333;
        }

        th {
            background: #1f1f2e;
        }

        tr:hover {
            background: #1a1a2e;
            transition: 0.3s;
        }

        .summary {
            margin-top: 20px;
            font-size: 18px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            color: #a855f7;
            text-decoration: none;
        }

        a:hover {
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
    <h2>Welcome, <?php echo $row['name']; ?></h2>
    <p>Course: <?php echo $row['course']; ?></p>

    <table>
        <tr>
            <th>Subject</th>
            <th>Marks (Out of 100)</th>
        </tr>
        <tr>
            <td>Database Management System</td>
            <td><?php echo $row['dbms']; ?></td>
        </tr>
        <tr>
            <td>Design and Analysis of Algorithms</td>
            <td><?php echo $row['daa']; ?></td>
        </tr>
        <tr>
            <td>Numerical and Statistical Analysis</td>
            <td><?php echo $row['nsa']; ?></td>
        </tr>
        <tr>
            <td>Server Side Web Development</td>
            <td><?php echo $row['web']; ?></td>
        </tr>
    </table>

    <div class="summary">
        <p><strong>Total Marks:</strong> <?php echo $total; ?> / 400</p>
        <p><strong>Percentage:</strong> <?php echo number_format($percentage, 2); ?>%</p>
    </div>

    <a href="update_profile.php">Update Profile</a><br>
    <a href="../logout.php">Logout</a>
</div>

</body>
</html>