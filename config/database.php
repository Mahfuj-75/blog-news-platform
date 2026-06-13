<?php

$host="localhost";
$user="root";
$password="";
$database="blog_news_platform";

$conn=new mysqli($host,$user,$password,$database);

if($conn->connect_error)
    {
        die("Connection Failed:" .$conn->connect_error);

        
    }



?>