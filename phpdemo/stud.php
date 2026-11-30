<html>
<head>
<title>STUDENT DETAILS</title>
</head>
<body>
<h2>List of s3 MCA students</h2>
<?php
$students=array("FIDHA","HAMNA","AVANTHIKA","SAHLA","DHINA");
echo"<table border='1'>";
echo"<tr>";
echo"<th>S1.No</th>";
echo"<th>Student Name</th>";
echo"</tr>";
for($i=0;$i<count($students);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$students[$i]."</td>";
echo"</tr>";
}
echo"</table>";
?>
</body>
</html>