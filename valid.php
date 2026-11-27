<?php 
$name =htmlspecialchars($_POST['name']) ;
$email= $_POST['email'];
$file=$_FILES['file']['name'];
echo $name;
echo "<br>";
echo  $email;
echo "<br>";
echo $file
?>