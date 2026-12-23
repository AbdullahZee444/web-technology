<?php
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS university_db");
mysqli_select_db($conn, "university_db");

$sql = "CREATE TABLE IF NOT EXISTS students (
    student_id VARCHAR(20) PRIMARY KEY,
    student_name VARCHAR(100),
    email VARCHAR(100),
    department VARCHAR(100),
    cgpa FLOAT
)";

mysqli_query($conn, $sql);

echo "Database connected successfully!<br>";

if (isset($_POST['insert'])) {
    $id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $cgpa = floatval($_POST['cgpa']);

    $sql = "INSERT INTO students VALUES ('$id', '$name', '$email', '$department', $cgpa)";

    if (mysqli_query($conn, $sql)) {
        echo "Student inserted successfully!<br>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $cgpa = floatval($_POST['cgpa']);

    $sql = "UPDATE students SET cgpa = $cgpa WHERE student_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "CGPA updated successfully!<br>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
}

if (isset($_POST['delete'])) {
    $id = mysqli_real_escape_string($conn, $_POST['student_id']);

    $sql = "DELETE FROM students WHERE student_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "Student deleted successfully!<br>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
}
?>

<h2>Insert Student</h2>

<form method="POST">
    Student ID:
    <input type="text" name="student_id" required><br><br>

    Student Name:
    <input type="text" name="student_name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Department:
    <input type="text" name="department" required><br><br>

    CGPA:
    <input type="number" step="0.01" name="cgpa" required><br><br>

    <button type="submit" name="insert">Insert Student</button>
</form>

<hr>

<h2>Update Student CGPA</h2>

<form method="POST">
    Student ID:
    <input type="text" name="student_id" required><br><br>

    New CGPA:
    <input type="number" step="0.01" name="cgpa" required><br><br>

    <button type="submit" name="update">Update CGPA</button>
</form>

<hr>

<h2>Delete Student</h2>

<form method="POST">
    Student ID:
    <input type="text" name="student_id" required><br><br>

    <button type="submit" name="delete">Delete Student</button>
</form>

<hr>

<h2>All Students</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Student ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>CGPA</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM students");

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['department']) . "</td>";
        echo "<td>" . htmlspecialchars($row['cgpa']) . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<?php
mysqli_close($conn);
?>
