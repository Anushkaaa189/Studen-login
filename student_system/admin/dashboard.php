<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            background: linear-gradient(135deg, #0f0f1a, #1a0033);
            font-family: Arial;
            color: white;
            text-align: center;
        }

        .container {
            width: 80%;
            margin: 40px auto;
            background: #111;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(128,0,255,0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            margin-bottom: 10px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        a.button {
            padding: 8px 14px;
            background: #7e22ce;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        a.button:hover {
            background: #a855f7;
            transform: scale(1.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #333;
        }

        th {
            background: #1f1f2e;
        }

        tr:hover {
            background: #1a1a2e;
            transition: 0.3s;
        }

        .actions a {
            margin: 0 5px;
            color: #a855f7;
            text-decoration: none;
        }

        .actions a:hover {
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
    <h2>Admin Dashboard</h2>

    <div class="top-bar">
        <a class="button" href="add_student.php">+ Add Student</a>
        <a class="button" href="../logout.php">Logout</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>DBMS</th>
            <th>DAA</th>
            <th>NSA</th>
            <th>WEB</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td><?php echo $row['dbms']; ?></td>
            <td><?php echo $row['daa']; ?></td>
            <td><?php echo $row['nsa']; ?></td>
            <td><?php echo $row['web']; ?></td>
            <td class="actions">
                <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>