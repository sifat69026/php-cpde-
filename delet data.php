<?php 

$con = mysqli_connect("localhost","root","","p_data");

$id = $_GET['id'];
$delete = "DELETE FROM new_datas WHERE id='$id'";
$result = mysqli_query($con,$delete);



?>