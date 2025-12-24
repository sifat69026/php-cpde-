<?php

// //decrypt data
// $edcoder = "A72ZJ5fcs2c4Rr+yYO9oDA==";
// $decodes = base64_decode($edcoder);
// $decrypte = openssl_decrypt($decodes,"AES-128-ECB","1s23ddsw322we3we",OPENSSL_RAW_DATA);
// echo $decrypte;

// // encrypt data
// $texts = "Hello World!";
// $encryed = openssl_encrypt($texts,"AES-128-ECB","1s23ddsw322we3we",OPENSSL_RAW_DATA);
// $encode = base64_encode($encryed);
// echo "<br>";
// echo $encode;
echo encrtyp("Hello SIFAT","1s23ddsw322we3we");
echo "<br>";
echo decrtyp("4T3131QwXqs8RdkiT5YAUQ==","1s23ddsw322we3we");

function encrtyp($text,$pass)
{
    $encr = openssl_encrypt($text,"AES-128-ECB",$pass,OPENSSL_RAW_DATA);
    $encod = base64_encode($encr);
    return $encod;

}

function decrtyp($text,$pass)
{
    $decod = base64_decode($text);
    $decr = openssl_decrypt($decod,"AES-128-ECB",$pass,OPENSSL_RAW_DATA);
    return $decr;

}

?>