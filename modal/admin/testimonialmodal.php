<?php
AuthAdmin();
$testimonials=getTableData('testimonial');

if(isset($_GET['ecatid'])){
	$ecatid=base64_decode($_GET['ecatid']);
	$sql = "SELECT * FROM `testimonial` WHERE `id`='". (int)$ecatid ."'";
	$rec_edit = mysqli_fetch_assoc(mysqli_query($conn,$sql));
}
?>