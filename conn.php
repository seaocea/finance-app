<?php  
 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); 
header("Access-Control-Allow-Headers: Content-Type, Authorization"); 
 
date_default_timezone_set('Asia/Jakarta'); 
 
//$host, $user, $pass, $db 
$connect = new mysqli("localhost", "root", "", "db_keuangan"); 

 
if($connect){ 
     //echo "Connected successfully"; 
}else{ 
 echo "Connection Failed"; 
 exit(); 
} 
 ?> 