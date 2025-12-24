<?php

$con = mysqli_connect("localhost","root","","p_data");

$name = $_GET['n'];
$mobile = $_GET['m'];
$email = $_GET['e'];
$address = $_GET['a'];

/*if(mysqli_connect_errno())
{
	echo "no connection" . mysqli_error();
	
}
else
	echo "connection";*/

$sql = "INSERT INTO new_datas(name,mobile,email,address) VALUES('$name','$mobile','$email','$address')";
$result = mysqli_query($con,$sql);

/*if($result)
	echo "<br>data insert";

else 
	echo "no insert";*/


?>