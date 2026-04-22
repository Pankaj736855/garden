<?php
AuthAdmin();
$categories=getTableData('categories');

function getCategoryList($parent_id=0,$sep=""){
	global $conn;
	$sql = "SELECT * FROM categories WHERE parent_id='". (int)$parent_id ."'";
	$query = mysqli_query($conn,$sql);
	$html = "";
	if(mysqli_num_rows($query)>0){
		while($row = mysqli_fetch_assoc($query)){
			$html .= "<tr>";
			$html .= "<td>#</td>";
            $html .= "<td><div class='d-flex align-items-center'><div class='flex-shrink-0 me-2'>";
            if(!empty($row['image'])){
                $html .= "<img src='".base_url."public/uploads/category/".$row['image']."' alt='". $row['alt'] ."' class='avatar-xs shadow'>";
            }else{
                $html .= "<img src='".base_url."public/front_assets/static/placeholder.png' alt='". $row['alt'] ."' class='avatar-xs shadow'>";
            }
            $html .= "</div>";
            $html .= "</div>";
            $html .= "</td>";
			$html .= "<td>". getParent($parent_id, $sep=' <span class="mdi mdi-arrow-right-thin"></span> '). $row['name'] ."</td>";
			$html .= "<td>". $row['slug'] ."</td>";
			$html .= "<td>". date("d M Y", strtotime($row['created_at'])) ."</td>";
			$html .= '<td>
                      <a href="'.base_url.'admin/category/edit/'.base64_encode($row['id']).'" class="mr-2 btn btn-secondary btn-sm"><i class="mdi mdi-pencil-outline"></i></a>
                      <a href="javascript:void(0)" class="btn btn-danger btn-sm delBtn" data-delId="'.$row['id'].'" data-delImg="'.$row['image'].'"><i class="mdi mdi-trash-can-outline"></i></a>
                      </td>';
			$html .= "</tr>";
			$html .= getCategoryList($row['id'],$sep.'>>');
		}
	}
	return $html;
}

function getParent($id,$sep=""){
	global $conn;
	$sql = "SELECT * FROM categories WHERE id='". (int)$id ."'";
	$query = mysqli_query($conn,$sql);
	$html = "";
	if(mysqli_num_rows($query)>0){
		while($row = mysqli_fetch_assoc($query)){
			$html .= getParent($row['parent_id'],$sep);
			$html .= $row['name'].$sep;
		}
	}
	return $html;
}


if(isset($_GET['ecatid'])){
	$ecatid=base64_decode($_GET['ecatid']);
	$sql = "SELECT * FROM `products` WHERE `id`='". (int)$ecatid ."'";
	$rec_edit = mysqli_fetch_assoc(mysqli_query($conn,$sql));
	$_SESSION['editcategory']=$rec_edit;
}else{
	unset($_SESSION['editcategory']);
}

function getCategoryoptionList($parent_id=0,$sep=""){
	global $conn;
	$sql = "SELECT * FROM categories WHERE parent_id='". (int)$parent_id ."'";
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
	$sql = "SELECT * FROM `categories` WHERE `id`='". (int)$id ."'";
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