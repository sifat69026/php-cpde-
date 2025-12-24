[10:52 pm, 24/12/2025] Md SIFAT mia: ?>
[10:53 pm, 24/12/2025] Md SIFAT mia: <?php

$con = mysqli_connect("localhost","root","","p_data");

$name = $_GET['n'];
$mobile = $_GET['m'];
$email = $_GET['e'];
$address = $_GET['a'];
$id = $_GET['id'];

$update = "UPDATE new_datas SET name='$name',mobile='$mobile',email='$email',address='$address' WHERE id='$id '";
$ruslt= mysqli_query($con ,$update);


?>