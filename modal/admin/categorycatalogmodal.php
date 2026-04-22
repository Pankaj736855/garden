<?php
AuthAdmin();
if(isset($_GET['ecatid'])){
	$ecatid=base64_decode($_GET['ecatid']);
	$rec_edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `category_catalog` WHERE `id`='".$ecatid."'"));
}
$parentcategories=getTableDataWhereClause('categories','parent_id',0);
$data=getTableData('category_catalog');
?>