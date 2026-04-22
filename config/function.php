<?php
function pr($url){
	echo "<pre>";
	print_r($url);
	echo "</pre>";
}

function redirect($url) {
	header("location:$url.php");
	die();
}

function redirectFront($url) {
	header("location:$url");
	die();
}

function AuthAdmin() {
	if(!isset($_SESSION['adminauth']) && empty($_SESSION['adminauth'])){
		redirectFront('login');
	}else{
		return false;
	}
}

//============query function=============
function getTableData($tableName){
	global $conn;
	$sql="SELECT * FROM $tableName order by id DESC";
	$result=mysqli_query($conn, $sql) or die('Query function failed!');
	$data=array();
	while($row=mysqli_fetch_assoc($result)){
		$data[]=$row;
	}
	return $data;
}

function getTableDataRow($tableName){
	global $conn;
	$sql="SELECT * FROM $tableName";
	$result=mysqli_query($conn, $sql) or die('Query function failed!');
	$data=mysqli_fetch_assoc($result);
	return $data;
}

function getTableDataWhereClause($tableName,$idSlug,$slug){
	global $conn;
	$sql="SELECT * FROM $tableName WHERE $idSlug='".$slug."'";
	$result=mysqli_query($conn, $sql) or die('Query function failed!');
	$data=array();
	while($row=mysqli_fetch_assoc($result)){
		$data[]=$row;
	}
	return $data;
}

function getTableDataWhereClauseSingle($tableName){
	global $conn;
	$sql="SELECT * FROM $tableName";
	$result=mysqli_query($conn, $sql) or die('Query function failed!');
	$data=mysqli_fetch_assoc($result);
	return $data;
}