<?php
$file = fopen("students.txt", "w");

fwrite($file, "Ali\n");
fwrite($file, "Ahmed\n");
fwrite($file, "Sara\n");

fclose($file);

$file = fopen("students.txt", "r");

$content = fread($file, filesize("students.txt"));

echo "<h2>Student Names</h2>";
echo nl2br($content);

fclose($file);
?>
