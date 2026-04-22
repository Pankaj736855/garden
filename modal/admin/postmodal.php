<?php
AuthAdmin();

if(isset($_GET['ecatid'])){
	$ecatid=base64_decode($_GET['ecatid']);
	$sql = "SELECT * FROM `post` WHERE `id`='". (int)$ecatid ."'";
	$rec_edit = mysqli_fetch_assoc(mysqli_query($conn,$sql));
	$_SESSION['editcategory']=$rec_edit;
}else{
	unset($_SESSION['editcategory']);
}

function getCategoryoptionList($parent_id=0,$sep=""){
	global $conn;
	$sql = "SELECT * FROM post_categories WHERE parent_id='". (int)$parent_id ."'";
	$query = mysqli_query($conn,$sql);
	$html = "";
	if(mysqli_num_rows($query)>0){
		while($row = mysqli_fetch_assoc($query)){
			if(!empty($_SESSION['editcategory']['cat_ids'])&&in_array($row['id'],unserialize($_SESSION['editcategory']['cat_ids']))){
				$html .= "<option selected value='".$row['id']."'>". getoptionParent($parent_id, $sep=' - '). $row['name'] ."</option>";
			}else{
				$html .= "<option value='".$row['id']."'>". getoptionParent($parent_id, $sep=' - '). $row['name'] ."</option>";
			}
			$html .= getCategoryoptionList($row['id'],$sep.'>>');
		}
	}
	return $html;
}

function getoptionParent($id,$sep=""){
	global $conn;
	$sql = "SELECT * FROM `post_categories` WHERE `id`='". (int)$id ."'";
	$query = mysqli_query($conn,$sql);
	$html = "";
	if(mysqli_num_rows($query)>0){
		while($row = mysqli_fetch_assoc($query)){
			$html .= getoptionParent($row['parent_id'],$sep);
			$html .= $row['name'].$sep;
		}
	}
	return $html;
}
?>