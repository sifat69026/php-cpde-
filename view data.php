<?php

header('Content-Type: application/json; charset=utf-8');
$con = mysqli_connect("localhost","root","","p_data");

$my_sql = "SELECT * FROM new_datas";
$result = mysqli_query($con,$my_sql);

$data = array();

foreach($result as $view)
{
  $id = $view['id'];
  $name = $view['name'];
  $mobile = $view['mobile'];
  $email = $view['email'];
  $address = $view['address'];
  
  $user = array(
  
  "id" => $id,
  "name" =>   $name ,
  "mobile" =>   $mobile,
  "email" =>   $email,
  "address" => $address
  );
  array_push($data,$user);
}
echo json_encode($data);

?>