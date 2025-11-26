

<?php
session_start();
include_once "connect.php";

$outgoing_id = $_SESSION['unique_id'];
$sql = mysqli_query($conn, "SELECT * FROM users WHERE NOT unique_id = {$outgoing_id} ORDER BY user_id DESC");

$output = "";
if(mysqli_num_rows($sql) == 0){
    $output .= "No users available to chat";
}elseif(mysqli_num_rows($sql) > 0){
    include "data.php"; // ملف صغير لتجهيز HTML المستخدمين
}
echo $output;
?>
