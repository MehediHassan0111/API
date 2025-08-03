<?php
header("Access-Control-Allow-Origin: *");
$name= $_GET['Name'];
$address = $_GET['address'];
echo " Hello  $name, your address is $address";


?>