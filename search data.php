<?php
header('Content-Type: application/json; charset=utf-8');
$con = mysqli_connect("localhost","root","","p_data");

$name = $_GET['n'];
$sql = "SELECT * FROM new_datas WHERE name LIKE '%$name%'";
$result = mysqli_query($con,$sql);

$data = array();

foreach($result as $item)
{
	$id = $item['id'];
	$name = $item['name'];
	$mobile = $item['mobile'];
	$email = $item['email'];
	$address = $item['address'];
	
	$new_user = array(
	
	"id" => $id,
	"name" => 	$name,
	"mobile" => $mobile,
	"email" => $email,
	"address" =>$address
	);
	
	array_push($data,$new_user );
}

echo json_encode($data);

?>