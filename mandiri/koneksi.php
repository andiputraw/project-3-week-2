<?php

$host = "db";
$username  = "myuser";
$passwd = "mysecretpassword";
$dbname = "mydatabase";

   //Creating a connection
   $conn = mysqli_connect($host, $username, $passwd, $dbname);

   if(!$conn){
      print("Connection Failed ");
   }