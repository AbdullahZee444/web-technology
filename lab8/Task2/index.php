<?php
$students = [
    "101" => [
        "name" => "Ali",
        "age" => 21,
        "department" => "Computer Science",
        "cgpa" => 3.8
    ],
    "102" => [
        "name" => "Ahmed",
        "age" => 22,
        "department" => "Software Engineering",
        "cgpa" => 3.2
    ],
    "103" => [
        "name" => "Sara",
        "age" => 20,
        "department" => "IT",
        "cgpa" => 2.7
    ]
];
if (isset($_POST['delete'])) {
    $id = $_POST['student_id'];

    if (isset($students[$id])) {
        unset($students[$id]);
        echo "Student record deleted successfully.";
    } else {
        echo "Student ID not found.";
    }
}
?>
<h2>Student Result Management System</h2>
<h3>Student Records</h3>
<?php
foreach ($students as $id => $student) {
    if ($student['cgpa'] >= 3.5) {
        $status = "Excellent";
    } elseif ($student['cgpa'] >= 3.0) {
        $status = "Good";
    } else {
        $status = "Average";
    }
    echo "Student ID: " . $id . "<br>";
    echo "Name: " . $student['name'] . "<br>";
    echo "Age: " . $student['age'] . "<br>";
    echo "Department: " . $student['department'] . "<br>";
    echo "CGPA: " . $student['cgpa'] . "<br>";
    echo "Status: " . $status . "<br><br>";
}
?>
<h3>Delete Student</h3>
<form method="post">
    Student ID:
    <input type="text" name="student_id" required>
    <button type="submit" name="delete">Delete</button>
</form>
<h3>Total Students: <?php echo count($students); ?></h3>
