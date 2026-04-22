<?php
session_start();
date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
include "function.php";
$DB_HOST="localhost";
$DB_USERNAME="root";
$DB_PASS="";
$DB_NAME="u829412325_garden";
$conn = mysqli_connect($DB_HOST,$DB_USERNAME,$DB_PASS,$DB_NAME) or die('Database not connected !');

// Create connection
$conobj = new mysqli($DB_HOST, $DB_USERNAME, $DB_PASS, $DB_NAME);

define('base_url','https://localhost/pankaj/garden/');