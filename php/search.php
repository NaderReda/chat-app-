<?php
session_start();
include_once "connect.php"; // تأكد إن الملف ده فيه إعدادات الاتصال بقاعدة البيانات

if(!isset($_SESSION['unique_id'])){
    echo "User not logged in";
    exit;
}

$outgoing_id = $_SESSION['unique_id'];
$searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);


$output = "";

$sql = mysqli_query($conn, "SELECT * FROM users 
            WHERE NOT unique_id = {$outgoing_id} 
            AND (fname LIKE '%{$searchTerm}%' OR lname LIKE '%{$searchTerm}%')");


if(mysqli_num_rows($sql) > 0){
    include "data.php"; // يعرض المستخدمين بنفس شكل users.php
}else{
    $output .= 'No user found related to your search term.';
}

echo $output;
?>
