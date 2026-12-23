<?php
echo "helo world \n";
$name = "Abdullah Zeeshn \n";
$age = 23;
echo "My name is $name I am $age year old";
$num1=6;
$num2=3;
echo "Add " . $num1+$num2."\n";
echo "Sub " . $num1-$num2."\n";
echo "Mul " . $num1*$num2."\n";
echo "Div " . $num1/$num2."\n";

$num3=9;
if($num3 % 2==0){
   echo "Even \n";
    }
else{
    echo "odd \n";
    }
$marks= readline("Enter your marks");
if($marks >= 80) {
    echo "A";
} 
elseif($marks >= 60){
    echo "B \n";
}  
elseif($marks >= 40){
    echo "C \n";
}  
else{
    echo "Fail \n";
}
for($i=0; $i<=10;$i++){
    echo " $i \n";
}
$fruit = array("mango","banana","orang","gava","kivi");
foreach ($fruit as $x) {
    echo "$x \n";
}
function square($number) {
    return $number ** 2;
}
echo square(5);

?>

<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    <button type="submit">Submit</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];

    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email);
}
?>


<!DOCTYPE html>
<html>
<body>

<form method="POST">

    Username:
    <input type="text" name="uname" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $uname = $_POST["uname"];
    $password = $_POST["password"];

    if ($uname == "admin" && $password == "1234") {
        echo "Login Successful";
    }
    else {
        echo "Invalid Login";
    }
}
?>

</body>
</html>

