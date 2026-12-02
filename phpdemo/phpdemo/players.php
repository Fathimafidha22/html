<html>
<head>
<title>PLAYERS DETAILS</title>
</head>
<body>
<h2>LIST OF PLAYERS</h2>
<?php
$players=array("VIRAT KOHLI","SANJU SAMSON","RAHUL","SACHIN");
echo"<table border='1'>";
echo"<tr>";
echo"<th>S1.No</th>";
echo"<th>players Name</th>";
echo"</tr>";
for($i=0;$i<count($players);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$players[$i]."</td>";
echo"</tr>";
}
echo"</table>";
?>
</body>
</html>