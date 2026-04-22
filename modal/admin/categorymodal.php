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
			$html .= "<td>". getParent($parent_id, $sep=' <span class="mdi mdi-arrow-right-thin"></span> '). $row['name'] ."";
			if($row['common_status']==1){
				$html .= "<span class='mdi mdi-star featuredcatstr text-warning'></span>";
			}
			$html .= "</td>";
			$html .= "<td>". $row['slug'] ."</td>";
			$html .= "<td>";
			$html .= "<div class='form-check form-switch'>";
			if($row['status']==1){
				$html .= "<input class='form-check-input statusbtn' value='". $row['id'] ."' data-tablename='categories' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>";
			}else{
				$html .= "<input class='form-check-input statusbtn' value='". $row['id'] ."' data-tablename='categories' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>";
			}
			$html .= "</div></td>";
			$html .= "<td>". date("d M Y", strtotime($row['created_at'])) ."</td>";
			$querycatproductsearch=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `id` FROM `products` WHERE cat_ids LIKE '%".'"'.$row['id'].'"'."%'"));
			$html .= '<td>';
			$html .= '<a href="'.base_url.'admin/category/edit/'.base64_encode($row['id']).'" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>';
			if(empty($querycatproductsearch)){
				$html .= '<a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" data-delId="'.$row['id'].'" data-delImg="'.$row['image'].'"><i class="mdi mdi-trash-can-outline"></i></a>';
			}else{
				$html .= '<a href="javascript:void(0)" class="btn btn-sm btn-soft-warning remove-list warnbtn"><i class="mdi mdi-trash-can-outline"></i></a>';
			}
			$html .=  '</td>';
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
	$sql = "SELECT * FROM `categories` WHERE `id`='". (int)$ecatid ."'";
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
			if($_SESSION['editcategory']['parent_id']==$row['id']){
				$html .= "<option selected value='".$row['id']."'>". getoptionParent($parent_id, $sep=' - '). $row['name'] ."</option>";
			}else{
				if($_SESSION['editcategory']['id']!=$row['id']){
					$html .= "<option value='".$row['id']."'>". getoptionParent($parent_id, $sep=' - '). $row['name'] ."</option>";
				}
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