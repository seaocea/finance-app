<?php  
include 'conn.php'; 
 
$username = isset($_POST['username']) ? $_POST['username'] : ''; 
$password = isset($_POST['password']) ? $_POST['password'] : ''; 
 
$query = "SELECT * FROM tbl_user WHERE username='$username' AND 
password='$password'"; 
$queryResult = $connect->query($query); 
 
$result = array(); 
while($fetchData = $queryResult->fetch_assoc()) { 
    $result[] = $fetchData; 
} 
echo json_encode($result); 
?> 