<?php

$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="chat_app";

$conn =  mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);

if(!$conn){
    die("something went wrong , database connection failed");

}