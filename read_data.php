<?php
require "db_connection.php";

// Select all students
$sql = "SELECT * FROM students_s";
$result = mysqli_query($connection, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #f1f8e9);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 25px;
        }

        .container {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            width: 90%;
            margin: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: linear-gradient(135deg, #1e88e5, #1565c0);
            color: white;
            padding: 14px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px;
            color: #333;
            border-bottom: 1px solid #e0e0e0;
        }

        tr:nth-child(even) {
            background-color: #f4f9ff;
        }

        tr:hover {
            background-color: #e3f2fd;
        }

        .edit-btn {
            background: linear-gradient(135deg, #43a047, #2e7d32);
            color: white;
            padding: 7px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.3s;
            display: inline-block;
        }

        .edit-btn:hover {
            box-shadow: 0 5px 12px rgba(0,0,0,0.2);
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

<h2>All Students</h2>

<div class="container">
    <table>
        <tr>
            <th>Student Number</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Action</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['student_number']}</td>";
            echo "<td>{$row['full_name']}</td>";
            echo "<td>{$row['email']}</td>";
            echo "<td>{$row['department']}</td>";
            echo "<td>
                    <a class='edit-btn' href='update_data.php?student_number={$row['student_number']}'>
                        Update
                    </a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

<?php mysqli_close($connection); ?>

</body>
</html>
