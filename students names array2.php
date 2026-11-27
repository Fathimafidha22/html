<!DOCTYPE HTML>
<html>
<head>
<title>STUDENT NAMES</title>
</head>
<body>
<h2>STUDENT NAMES ARRAY</h2>

<?php
$name=["hamna","fidha","avanthi","sahla","nehala"];
$t=$name;
echo"<h3>Displaying using print_r()</h3>";
print_r($name);
echo"<br>br>";
echo "<h3>sorting using asort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";
echo"<h3>sorting using arsort()</h3>";
arsort($name);
print_r($name);
?>
</body>
</html>