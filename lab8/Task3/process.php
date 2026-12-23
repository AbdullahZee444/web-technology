
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['student_id'])) {

    if (empty($_GET['student_id']) || empty($_GET['department'])) {
        echo "Please fill all search fields.";
    } else {
        echo "<h2>Student Search Details</h2>";
        echo "Student ID: " . htmlspecialchars($_GET['student_id']) . "<br>";
        echo "Department: " . htmlspecialchars($_GET['department']);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['password']) ||
        empty($_POST['age']) ||
        empty($_POST['department']) ||
        empty($_POST['cgpa'])
    ) {
        echo "Please fill all registration fields.";
    } else {
        echo "<h2>Student Registration Details</h2>";
        echo "Name: " . htmlspecialchars($_POST['name']) . "<br>";
        echo "Email: " . htmlspecialchars($_POST['email']) . "<br>";
        echo "Password: " . htmlspecialchars($_POST['password']) . "<br>";
        echo "Age: " . htmlspecialchars($_POST['age']) . "<br>";
        echo "Department: " . htmlspecialchars($_POST['department']) . "<br>";
        echo "CGPA: " . htmlspecialchars($_POST['cgpa']) . "<br>";
    }
}
?>
