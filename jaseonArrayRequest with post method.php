<?php

$file = file_get_contents('php://input');
$jsonArray = json_decode($file, true);
$jsonobj = $jsonArray[0];

$pass = $jsonobj['pass'];

$temp = array();

if($pass=="1234")
{
    $mytemp = array();
    $mytemp['output']='valid password = '.$pass;
    array_push($temp,$mytemp);

    echo json_encode($temp);
}

else{
    $mytemp = array();
    $mytemp['output']='Invalid password = '.$pass;
    array_push($temp,$mytemp);

    echo json_encode($mytemp);
}




?>