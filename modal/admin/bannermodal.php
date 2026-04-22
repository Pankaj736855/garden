<?php
AuthAdmin();
$banners=getTableData('banners');
$parentcategories=getTableDataWhereClause('categories','parent_id',0);

if(isset($_GET['ecatid'])){
	$ecatid=base64_decode($_GET['ecatid']);
	$sql = "SELECT * FROM `banners` WHERE `id`='". (int)$ecatid ."'";
	$rec_edit = mysqli_fetch_assoc(mysqli_query($conn,$sql));
}
?>