<?php
require "db_connection.php";

$id = $_GET["student_number"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $department = $_POST["department"];


    $sql = "UPDATE students_s SET department = '$department'";

    if (mysqli_query($connection, $sql)) {
        header("Location: read_data.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}

$sql = "SELECT * FROM students_s WHERE student_number = '$id'";
$result = mysqli_query($connection, $sql);
$student = mysqli_fetch_assoc($result);

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Department</title>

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
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            width: 500px;
            margin: auto;
        }

        label {
            font-weight: bold;
            color: #1e88e5;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #90caf9;
            font-size: 14px;
        }

        .btn-group {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        button {
            background: linear-gradient(135deg, #43a047, #2e7d32);
            color: white;
            padding: 10px 22px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .cancel-link {
            text-decoration: none;
            color: #1565c0;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>Update Department for All Students</h2>

<div class="container">
    <form method="POST" action="update_data.php?student_number=<?php echo $id; ?>">

        <label>Student Number</label>
        <input type="text" value="<?php echo $student['student_number']; ?>" readonly>

        <br><br>

        <label>Current Department</label>
        <input type="text" value="<?php echo $student['department']; ?>" readonly>

        <br><br>

        <label>Choose New Department (applies to ALL students)</label>
        <select name="department" required>
            <option value="">-- Select Department --</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Systems">Information Systems</option>
            <option value="Software Engineering">Software Engineering</option>
            <option value="Cyber Security">Cyber Security</option>
        </select>

        <div class="btn-group">
            <button type="submit">Update All Students</button>
            <a class="cancel-link" href="read_data.php">Cancel</a>
        </div>

    </form>
</div>

</body>
</html>
