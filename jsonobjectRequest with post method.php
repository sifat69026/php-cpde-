<?php

// $pass = $_POST['pass'];


$file = file_get_contents('php://input');
$data = json_decode($file, true);


 $pass = $data['pass'];
$temp = array();

if($pass==1234){

    $temp['output'] = 'valid password = '.$pass;

    echo json_encode($temp);

}

    
else
{
 $temp['output'] = 'invali passwoerd';

    echo json_encode ($temp);
}
   


?> 