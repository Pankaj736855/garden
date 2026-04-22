<?php
$settings=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `settings`"));
$resultp=mysqli_query($conn,"SELECT * FROM `categories` WHERE parent_id=0 AND `status`=1");
$parentcategories=array();
while($row=mysqli_fetch_assoc($resultp)){
    $parentcategories[]=$row;
}
$pages=mysqli_query($conn,"SELECT * FROM `page` WHERE `status`=1 ORDER BY `name` ASC");

$categories=mysqli_query($conn,"SELECT * FROM `categories` WHERE `status`=1 AND `parent_id`=0 AND `common_status` < 1 ORDER BY `sr` ASC");
?>