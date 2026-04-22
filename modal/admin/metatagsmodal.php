<?php
AuthAdmin();
$meta_tags=getTableData('meta_tags');

if(isset($_GET['ecatid'])){
	$ecatid=base64_decode($_GET['ecatid']);
	$sql = "SELECT * FROM `meta_tags` WHERE `id`='". (int)$ecatid ."'";
	$rec_edit = mysqli_fetch_assoc(mysqli_query($conn,$sql));
}
?>