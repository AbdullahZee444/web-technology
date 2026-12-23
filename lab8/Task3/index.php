
<h2>Student Registration and Result Portal</h2>

<h3>Student Search (GET)</h3>

<form action="process.php" method="get">
    Student ID:
    <input type="text" name="student_id" required><br><br>

    Department:
    <input type="text" name="department" required><br><br>

    <button type="submit">Search</button>
</form>

<hr>

<h3>Student Registration (POST)</h3>

<form action="process.php" method="post">
    Student Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    Age:
    <input type="number" name="age" required><br><br>

    Department:
    <input type="text" name="department" required><br><br>

    CGPA:
    <input type="number" name="cgpa" step="0.01" required><br><br>

    <button type="submit">Register</button>
</form>
