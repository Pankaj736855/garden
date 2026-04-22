<?php
include "../config/config.php";
define('MAX_FILE_SIZE', 1048576);
// --- Login
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==1){
        $username=$_POST['username'];
        $pwd=md5($_POST['pwd']);
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $sql="SELECT * FROM `admin` WHERE email='".$username."' AND pwd='".$pwd."'";
        }else{
            $sql="SELECT * FROM `admin` WHERE username='".$username."' AND pwd='".$pwd."'";
        }
        $result=mysqli_query($conn, $sql) or die('Query failed!');
        if(mysqli_num_rows($result)){
            $rec=mysqli_fetch_assoc($result);
            $_SESSION['adminauth']=$rec;
            echo json_encode(array('Code'=>201));
        }else{
            echo json_encode(array('Code'=>202));
        }
    }
}
// --- end Login

// --- add category
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==2){
        $slug=mysqli_real_escape_string($conn,$_POST['slug']);
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `slug` FROM `categories` WHERE `slug`='".$slug."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>206));
            die;
        }

        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/category/".$e_img)){
                        unlink("../public/uploads/category/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/category/".$filename);
            }else{
                $filename=$e_img;
            }
        }
        
        $e_bc_image=$_POST['e_bc_image'];        
        if(isset($_FILES['bc_image'])){
            $image_filename = pathinfo($_FILES['bc_image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_bc_image)&&!empty($e_bc_image)){
                    if(file_exists("../public/uploads/category/".$e_bc_image)){
                        unlink("../public/uploads/category/".$e_bc_image);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['bc_image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['bc_image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filenamebc=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["bc_image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/category/".$filenamebc);
            }else{
                $filenamebc=$e_bc_image;
            }
        }
        
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $parent_id=$_POST['parent_id'];
        $sr=$_POST['sr'];
        $status=$_POST['cat_status'];
        $common_status=(isset($_POST['common_status']))?1:0;
        $tag_line=mysqli_real_escape_string($conn,$_POST['tag_line']);
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        // SEO Tags
        $meta_title=mysqli_real_escape_string($conn,$_POST['meta_title']);
        $meta_keyword=mysqli_real_escape_string($conn,$_POST['meta_keyword']);
        $meta_desc=mysqli_real_escape_string($conn,$_POST['meta_desc']);
        $head_codes=mysqli_real_escape_string($conn,$_POST['head_codes']);
        $body_codes=mysqli_real_escape_string($conn,$_POST['body_codes']);
        $bc_alt=mysqli_real_escape_string($conn,$_POST['bc_alt']);
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `categories` SET `name`='".$name."', `slug`='".$slug."', `parent_id`='".$parent_id."', `sr`='".$sr."', `status`='".$status."', `common_status`='".$common_status."',
            `tag_line`='".$tag_line."', `content`='".$content."', `image`='".$filename."', `alt`='".$alt."', `bc_alt`='".$bc_alt."', `bc_image`='".$filenamebc."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>203));
        }else{
            $sql_cat="UPDATE `categories` SET `name`='".$name."', `slug`='".$slug."', `parent_id`='".$parent_id."', `sr`='".$sr."', `status`='".$status."', `common_status`='".$common_status."',
            `tag_line`='".$tag_line."', `content`='".$content."', `image`='".$filename."', `alt`='".$alt."', `bc_alt`='".$bc_alt."', `bc_image`='".$filenamebc."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."' 
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>204));
        }
    }
}
// --- end

// --- delete category
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==3){
        $delId=$_POST['delId'];
        $delImg=$_POST['delImg'];
        $querycatproductsearch=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `id` FROM `products` WHERE cat_ids LIKE '%".'"'.$delId.'"'."%'"));
        if(empty($querycatproductsearch)){
            $sql_cat_del="DELETE FROM `categories` WHERE id='".$delId."'";
            if(!empty($delImg)){
                if(file_exists('../public/uploads/category/'.$delImg)){
                    unlink('../public/uploads/category/'.$delImg);
                }
            }
            mysqli_query($conn,$sql_cat_del);
            echo json_encode(array('Code'=>204));
        }else{
            echo json_encode(array('Code'=>226));
        }
    }
}
// --- end delete category

// --- add product
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==4){
        $slug=mysqli_real_escape_string($conn,$_POST['slug']);
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `slug` FROM `products` WHERE `slug`='".$slug."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>207));
            die;
        }
        $filesmsg="<span class='mdi mdi-close-circle closimgsbtn'></span>";
        $filenames=array();
        if(isset($_FILES['files'])&&!empty($_FILES['files']['name'][0])){
            foreach ($_FILES['files']['error'] as $key => $error) {
                if ($error === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES['files']['tmp_name'][$key];
                    $fileName = $_FILES['files']['name'][$key];
                    $fileSize = $_FILES['files']['size'][$key];
                    if ($fileSize > MAX_FILE_SIZE) {
                        $filesmsg.="<p class='mb-1 pb-1 border-bottom text-warning'>File '$fileName' exceeds the 1MB size limit and was not uploaded.</p>";
                        continue;
                    }
                    $newFileName = uniqid('img_', true) . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
                    $filenames[]=$newFileName;
                    $destination = "../public/uploads/products/" . $newFileName;
                    if (move_uploaded_file($tmpName, $destination)) {
                        $filesmsg.="<p class='mb-1 pb-1 border-bottom text-success'>File '$fileName' uploaded successfully as '$newFileName'.</p>";
                    } else {
                        $filesmsg.="<p class='mb-1 pb-1 border-bottom text-danger'>Failed to upload file '$fileName'.</p>";
                    }
                } else {
                    $filesmsg.="<p class='mb-1 pb-1 border-bottom text-danger'>Error uploading file: " . $error . "</p>";
                }
            }
        }
        $imagesname=$filenames;
        $e_img=$_POST['e_img'];
        if(isset($_FILES['display_img'])){
            $image_filename = pathinfo($_FILES['display_img']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/products/".$e_img)){
                        unlink("../public/uploads/products/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['display_img']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>210));
                    die;
                }
                $file=$_FILES['display_img']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["display_img"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/products/".$filename);
            }else{
                $filename=$e_img;
            }
        }

        $e_back_img=$_POST['e_back_img']; 
        if(isset($_FILES['back_img'])){
            $backmgfilename = pathinfo($_FILES['back_img']['name'], PATHINFO_FILENAME);
            if(!empty($backmgfilename)){
                if(isset($e_back_img)&&!empty($e_back_img)){
                    if(file_exists("../public/uploads/products/".$e_back_img)){
                        unlink("../public/uploads/products/".$e_back_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['back_img']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>211));
                    die;
                }
                $filebackimg=$_FILES['back_img']['name'];
                $ext = pathinfo($filebackimg, PATHINFO_EXTENSION);
                $backfilename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["back_img"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/products/".$backfilename);
            }else{
                $backfilename=$e_back_img;
            }
        }
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $packing=mysqli_real_escape_string($conn,$_POST['packing']);
        $p_type=mysqli_real_escape_string($conn,$_POST['p_type']);
        $tag_line=mysqli_real_escape_string($conn,$_POST['tag_line']);
        $cat_ids=(isset($_POST['cat_ids']))?serialize($_POST['cat_ids']):'';
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $regular_price=$_POST['regular_price'];
        $sale_price=$_POST['sale_price'];
        $qty=$_POST['qty'];
        $stock_status=(isset($_POST['stock_status']))?$_POST['stock_status']:'';
        $display_img_alt=mysqli_real_escape_string($conn,$_POST['display_img_alt']);
        $back_img_alt=mysqli_real_escape_string($conn,$_POST['back_img_alt']);
        // SEO Tags
        $meta_title=mysqli_real_escape_string($conn,$_POST['meta_title']);
        $meta_keyword=mysqli_real_escape_string($conn,$_POST['meta_keyword']);
        $meta_desc=mysqli_real_escape_string($conn,$_POST['meta_desc']);
        $head_codes=mysqli_real_escape_string($conn,$_POST['head_codes']);
        $body_codes=mysqli_real_escape_string($conn,$_POST['body_codes']);
        $status=$_POST['pro_status'];
        $seriesnum=$_POST['seriesnum'];
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `products` SET `name`='".$name."', `slug`='".$slug."', `packing`='".$packing."', `type`='".$p_type."',
            `tag_line`='".$tag_line."', `cat_ids`='".$cat_ids."', `regular_price`='".$regular_price."', `sale_price`='".$sale_price."', 
            `qty`='".$qty."', `stock_status`='".$stock_status."',
            `content`='".$content."', `status`='".$status."', `seriesnum`='".$seriesnum."',
            `back_img`='".$backfilename."', `back_img_alt`='".$back_img_alt."', `display_img`='".$filename."', `display_img_alt`='".$display_img_alt."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."'";
            $result=mysqli_query($conn,$sql_cat);
            $lastInsertId = mysqli_insert_id($conn);
            foreach($imagesname as $imgname){
                $queryimages="INSERT INTO `product_images` SET `filename`='".$imgname."', `p_id`='".$lastInsertId."'";
                mysqli_query($conn,$queryimages);
            }
            echo json_encode(array('Code'=>212,'filesmsg'=>$filesmsg));
        }else{
            $sql_cat="UPDATE `products` SET `name`='".$name."', `slug`='".$slug."', `packing`='".$packing."', `type`='".$p_type."',
            `tag_line`='".$tag_line."', `cat_ids`='".$cat_ids."', `regular_price`='".$regular_price."', `sale_price`='".$sale_price."',
            `qty`='".$qty."', `stock_status`='".$stock_status."', 
            `content`='".$content."', `status`='".$status."',`seriesnum`='".$seriesnum."',
            `back_img`='".$backfilename."', `back_img_alt`='".$back_img_alt."', `display_img`='".$filename."', `display_img_alt`='".$display_img_alt."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."' 
            WHERE `id`='".$_POST['e_id']."'";
            foreach($imagesname as $imgname){
                $queryimages="INSERT INTO `product_images` SET `filename`='".$imgname."', `p_id`='".$_POST['e_id']."'";
                mysqli_query($conn,$queryimages);
            }
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>213,'filesmsg'=>$filesmsg));
        }
    }
}
// --- end

// --- delete product
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==5){
        $delId=$_POST['delId'];
        $delback_img=$_POST['delback_img'];
        $deldisplayimg=$_POST['deldisplayimg'];
        $sql_cat_del="DELETE FROM `products` WHERE id='".$delId."'";
        $imagesdata=getTableDataWhereClause('product_images','p_id',$delId);
        foreach($imagesdata as $img){
            if(!empty($img)){
                if(file_exists('../public/uploads/products/'.$img['filename'])){
                    unlink('../public/uploads/products/'.$img['filename']);
                }
            }
        }
        if(!empty($deldisplayimg)){
            if(file_exists('../public/uploads/products/'.$deldisplayimg)){
                unlink('../public/uploads/products/'.$deldisplayimg);
            }
        }
        if(!empty($delback_img)){
            if(file_exists('../public/uploads/products/'.$delback_img)){
                unlink('../public/uploads/products/'.$delback_img);
            }
        }
        mysqli_query($conn,"DELETE FROM `product_images` WHERE `p_id`='".$delId."'");
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>214));
    }
}
// --- end delete product

// --- Login
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==14){
        $imgid=$_POST['imgid'];
        $imgval=$_POST['imgval'];
        $sql="UPDATE `product_images` SET `sort`='".$imgval."' WHERE `id`='".$imgid."'";
        $result=mysqli_query($conn, $sql);
        echo json_encode(array('Code'=>225));
    }
}
// --- end Login

// --- add website details
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==9){
        $e_logo=$_POST['e_logo'];
        if(isset($_FILES['logo'])){
            $image_logo = pathinfo($_FILES['logo']['name'], PATHINFO_FILENAME);
            if(!empty($image_logo)){
                // Validate file size
                $fileSize = $_FILES['logo']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>219));
                    die;
                }
                if(isset($e_logo)&&!empty($e_logo)){
                    if(file_exists("../public/uploads/settings/".$e_logo)){
                        unlink("../public/uploads/settings/".$e_logo);
                    }
                }
                $file=$_FILES['logo']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $logoname=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["logo"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/settings/".$logoname);
            }else{
                $logoname=$e_logo;
            }
        }

        $e_logo2=$_POST['e_logo2'];
        if(isset($_FILES['logo2'])){
            $image_logo2 = pathinfo($_FILES['logo2']['name'], PATHINFO_FILENAME);
            if(!empty($image_logo2)){
                // Validate file size
                $fileSize = $_FILES['logo2']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>219));
                    die;
                }
                if(isset($e_logo2)&&!empty($e_logo2)){
                    if(file_exists("../public/uploads/settings/".$e_logo2)){
                        unlink("../public/uploads/settings/".$e_logo2);
                    }
                }
                $file=$_FILES['logo2']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $logo2name=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["logo2"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/settings/".$logo2name);
            }else{
                $logo2name=$e_logo2;
            }
        }

        $e_favicon=$_POST['e_favicon']; 
        if(isset($_FILES['favicon'])){
            $backmgfilename = pathinfo($_FILES['favicon']['name'], PATHINFO_FILENAME);
            if(!empty($backmgfilename)){
                // Validate file size
                $fileSize = $_FILES['favicon']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>220));
                    die;
                }
                if(isset($e_favicon)&&!empty($e_favicon)){
                    if(file_exists("../public/uploads/settings/".$e_favicon)){
                        unlink("../public/uploads/settings/".$e_favicon);
                    }
                }
                $filebackimg=$_FILES['favicon']['name'];
                $ext = pathinfo($filebackimg, PATHINFO_EXTENSION);
                $faviconname=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["favicon"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/settings/".$faviconname);
            }else{
                $faviconname=$e_favicon;
            }
        }
        $mobiles=serialize($_POST['mobiles']);
        $emails=serialize($_POST['emails']);
        $address=mysqli_real_escape_string($conn,$_POST['address']);
        $office_time=mysqli_real_escape_string($conn,$_POST['office_time']);
        $footer_tag_line=mysqli_real_escape_string($conn,$_POST['footer_tag_line']);
        $iframe_link=mysqli_real_escape_string($conn,$_POST['iframe_link']);
        $map_link=mysqli_real_escape_string($conn,$_POST['map_link']);
        $logo_alt=mysqli_real_escape_string($conn,$_POST['logo_alt']);
        $logo2_alt=mysqli_real_escape_string($conn,$_POST['logo2_alt']);
        $favicon_alt=mysqli_real_escape_string($conn,$_POST['favicon_alt']);
        // Social Links
        $facebook=mysqli_real_escape_string($conn,$_POST['facebook']);
        $instagram=mysqli_real_escape_string($conn,$_POST['instagram']);
        $twitter=mysqli_real_escape_string($conn,$_POST['twitter']);
        $youtube=mysqli_real_escape_string($conn,$_POST['youtube']);
        $linkedin=mysqli_real_escape_string($conn,$_POST['linkedin']);
        $pinterest=mysqli_real_escape_string($conn,$_POST['pinterest']);
        // Mail Setup
        $to_mail=mysqli_real_escape_string($conn,$_POST['to_mail']);
        $fromname=mysqli_real_escape_string($conn,$_POST['fromname']);
        $cc_mail=serialize($_POST['cc_mail']);
        $bcc_mail=serialize($_POST['bcc_mail']);
        // SEO Tags
        $head_codes=mysqli_real_escape_string($conn,$_POST['head_codes']);
        $body_codes=mysqli_real_escape_string($conn,$_POST['body_codes']);
        $copyright=mysqli_real_escape_string($conn,$_POST['copyright']);
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `settings` SET `mobiles`='".$mobiles."', `emails`='".$emails."', 
            `address`='".$address."', `office_time`='".$office_time."', `footer_tag_line`='".$footer_tag_line."', `iframe_link`='".$iframe_link."', `map_link`='".$map_link."', 
            `logo`='".$logoname."', `logo_alt`='".$logo_alt."', `logo2`='".$logo2name."', `logo2_alt`='".$logo2_alt."', `favicon`='".$faviconname."', `favicon_alt`='".$favicon_alt."', 
            `facebook`='".$facebook."', `instagram`='".$instagram."', `twitter`='".$twitter."', 
            `youtube`='".$youtube."', `linkedin`='".$linkedin."', `pinterest`='".$pinterest."',
            `to_mail`='".$to_mail."', `fromname`='".$fromname."', `cc_mail`='".$cc_mail."', `bcc_mail`='".$bcc_mail."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."', `copyright`='".$copyright."'";
        }else{
            $sql_cat="UPDATE `settings` SET `mobiles`='".$mobiles."', `emails`='".$emails."', 
            `address`='".$address."', `office_time`='".$office_time."', `footer_tag_line`='".$footer_tag_line."', `iframe_link`='".$iframe_link."', `map_link`='".$map_link."', 
            `logo`='".$logoname."', `logo_alt`='".$logo_alt."', `logo2`='".$logo2name."', `logo2_alt`='".$logo2_alt."', `favicon`='".$faviconname."', `favicon_alt`='".$favicon_alt."',  
            `facebook`='".$facebook."', `instagram`='".$instagram."', `twitter`='".$twitter."', 
            `youtube`='".$youtube."', `linkedin`='".$linkedin."', `pinterest`='".$pinterest."',
            `to_mail`='".$to_mail."', `fromname`='".$fromname."', `cc_mail`='".$cc_mail."', `bcc_mail`='".$bcc_mail."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."', `copyright`='".$copyright."'
            WHERE `id`='".$_POST['e_id']."'";
        }
        mysqli_query($conn,$sql_cat);
        echo json_encode(array('Code'=>218));
    }
}
// --- end

// --- add meta tags
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==10){
        $slug=mysqli_real_escape_string($conn,$_POST['slug']);
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `slug` FROM `meta_tags` WHERE `slug`='".$slug."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>219));
            die;
        }
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $meta_title=mysqli_real_escape_string($conn,$_POST['meta_title']);
        $meta_keyword=mysqli_real_escape_string($conn,$_POST['meta_keyword']);
        $meta_desc=mysqli_real_escape_string($conn,$_POST['meta_desc']);
        $head_codes=mysqli_real_escape_string($conn,base64_decode($_POST['head_codes']));
        $body_codes=mysqli_real_escape_string($conn,base64_decode($_POST['body_codes']));
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `meta_tags` SET `name`='".$name."', `slug`='".$slug."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>220));
        }else{
            $sql_cat="UPDATE `meta_tags` SET `name`='".$name."', `slug`='".$slug."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."' 
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>221));
        }
    }
}
// --- end

// Add sitemap
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==12){
        if(isset($_FILES['sitemap'])){
            $backmgfilename = pathinfo($_FILES['sitemap']['name'], PATHINFO_FILENAME);
            if(!empty($backmgfilename)){
                if(file_exists("../sitemap.xml")){
                    unlink("../sitemap.xml");
                }
                $filebackimg=$_FILES['sitemap']['name'];
                $ext = pathinfo($filebackimg, PATHINFO_EXTENSION);
                $sitemapname='sitemap.xml';
                $tmp_name = $_FILES["sitemap"]["tmp_name"];
                move_uploaded_file($tmp_name, "../".$sitemapname);
            }
        }
        echo json_encode(array('Code'=>223));
    }
}
// end

// delete sitemap
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==13){
        if(file_exists("../sitemap.xml")){
            unlink("../sitemap.xml");
        }
        echo json_encode(array('Code'=>224));
    }
}
// end

// --- add post
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==15){
        $slug=mysqli_real_escape_string($conn,$_POST['slug']);
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `slug` FROM `post` WHERE `slug`='".$slug."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>229));
            die;
        }

        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/post/".$e_img)){
                        unlink("../public/uploads/post/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>227));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/post/".$filename);
            }else{
                $filename=$e_img;
            }
        }

        $e_bc_img=$_POST['e_bc_img'];        
        if(isset($_FILES['bc_img'])){
            $bc_img_filename = pathinfo($_FILES['bc_img']['name'], PATHINFO_FILENAME);
            if(!empty($bc_img_filename)){
                if(isset($e_bc_img)&&!empty($e_bc_img)){
                    if(file_exists("../public/uploads/post/".$e_bc_img)){
                        unlink("../public/uploads/post/".$e_bc_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['bc_img']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>228));
                    die;
                }
                $file=$_FILES['bc_img']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $bcfilename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["bc_img"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/post/".$bcfilename);
            }else{
                $bcfilename=$e_bc_img;
            }
        }
        
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $author=mysqli_real_escape_string($conn,$_POST['author']);
        $tag_line=mysqli_real_escape_string($conn,$_POST['tag_line']);
        $cat_ids=(isset($_POST['cat_ids']))?serialize($_POST['cat_ids']):'';
        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        $bc_alt=mysqli_real_escape_string($conn,$_POST['bc_alt']);
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $date=mysqli_real_escape_string($conn,$_POST['date']);
        $time=mysqli_real_escape_string($conn,$_POST['time']);
        $status=mysqli_real_escape_string($conn,$_POST['status']);
        
        // SEO Tags
        $meta_title=mysqli_real_escape_string($conn,$_POST['meta_title']);
        $meta_keyword=mysqli_real_escape_string($conn,$_POST['meta_keyword']);
        $meta_desc=mysqli_real_escape_string($conn,$_POST['meta_desc']);
        $head_codes=mysqli_real_escape_string($conn,$_POST['head_codes']);
        $body_codes=mysqli_real_escape_string($conn,$_POST['body_codes']);
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `post` SET `name`='".$name."', `slug`='".$slug."', `author`='".$author."', 
            `tag_line`='".$tag_line."', `cat_ids`='".$cat_ids."', `image`='".$filename."', `alt`='".$alt."', 
            `bc_img`='".$bcfilename."', `bc_alt`='".$bc_alt."', `content`='".$content."', `date`='".$date."', 
            `time`='".$time."', `status`='".$status."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>230));
        }else{
            $sql_cat="UPDATE `post` SET `name`='".$name."', `slug`='".$slug."', `author`='".$author."', 
            `tag_line`='".$tag_line."', `cat_ids`='".$cat_ids."', `image`='".$filename."', `alt`='".$alt."', 
            `bc_img`='".$bcfilename."', `bc_alt`='".$bc_alt."', `content`='".$content."', `date`='".$date."', 
            `time`='".$time."', `status`='".$status."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."' 
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>231));
        }
    }
}
// --- end

// --- add post category
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==16){
        $slug=mysqli_real_escape_string($conn,$_POST['slug']);
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `slug` FROM `post_categories` WHERE `slug`='".$slug."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>206));
            die;
        }

        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/post/".$e_img)){
                        unlink("../public/uploads/post/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/post/".$filename);
            }else{
                $filename=$e_img;
            }
        }
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $parent_id=$_POST['parent_id'];
        $status=$_POST['post_status'];
        $tag_line=mysqli_real_escape_string($conn,$_POST['tag_line']);
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        // SEO Tags
        $meta_title=mysqli_real_escape_string($conn,$_POST['meta_title']);
        $meta_keyword=mysqli_real_escape_string($conn,$_POST['meta_keyword']);
        $meta_desc=mysqli_real_escape_string($conn,$_POST['meta_desc']);
        $head_codes=mysqli_real_escape_string($conn,$_POST['head_codes']);
        $body_codes=mysqli_real_escape_string($conn,$_POST['body_codes']);
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `post_categories` SET `name`='".$name."', `slug`='".$slug."', `parent_id`='".$parent_id."',
            `tag_line`='".$tag_line."', `content`='".$content."', `status`='".$status."', `image`='".$filename."', `alt`='".$alt."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>203));
        }else{
            $sql_cat="UPDATE `post_categories` SET `name`='".$name."', `slug`='".$slug."', `parent_id`='".$parent_id."',
            `tag_line`='".$tag_line."', `content`='".$content."', `status`='".$status."', `image`='".$filename."', `alt`='".$alt."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."' 
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>204));
        }
    }
}
// --- end

// --- add category
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==19){
        $slug=mysqli_real_escape_string($conn,$_POST['slug']);
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `slug` FROM `page` WHERE `slug`='".$slug."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>206));
            die;
        }

        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/page/".$e_img)){
                        unlink("../public/uploads/page/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/page/".$filename);
            }else{
                $filename=$e_img;
            }
        }

        $e_bc_img=$_POST['e_bc_img'];        
        if(isset($_FILES['bc_img'])){
            $bc_img_filename = pathinfo($_FILES['bc_img']['name'], PATHINFO_FILENAME);
            if(!empty($bc_img_filename)){
                if(isset($e_bc_img)&&!empty($e_bc_img)){
                    if(file_exists("../public/uploads/page/".$e_bc_img)){
                        unlink("../public/uploads/page/".$e_bc_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['bc_img']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['bc_img']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $bcfilename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["bc_img"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/page/".$bcfilename);
            }else{
                $bcfilename=$e_bc_img;
            }
        }

        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $tag_line=mysqli_real_escape_string($conn,$_POST['tag_line']);
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        // SEO Tags
        $meta_title=mysqli_real_escape_string($conn,$_POST['meta_title']);
        $meta_keyword=mysqli_real_escape_string($conn,$_POST['meta_keyword']);
        $meta_desc=mysqli_real_escape_string($conn,$_POST['meta_desc']);
        $head_codes=mysqli_real_escape_string($conn,$_POST['head_codes']);
        $body_codes=mysqli_real_escape_string($conn,$_POST['body_codes']);
        $status=$_POST['page_status'];
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `page` SET `name`='".$name."', `slug`='".$slug."',
            `tag_line`='".$tag_line."', `content`='".$content."', `image`='".$filename."', `alt`='".$alt."',
            `bc_img`='".$bcfilename."', `bc_alt`='".$alt."', `status`='".$status."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>203));
        }else{
            $sql_cat="UPDATE `page` SET `name`='".$name."', `slug`='".$slug."',
            `tag_line`='".$tag_line."', `content`='".$content."', `image`='".$filename."', `alt`='".$alt."',
            `bc_img`='".$bcfilename."', `bc_alt`='".$alt."', `status`='".$status."',
            `meta_title`='".$meta_title."', `meta_keyword`='".$meta_keyword."', `meta_desc`='".$meta_desc."',
            `head_codes`='".$head_codes."', `body_codes`='".$body_codes."' 
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>204));
        }
    }
}
// --- end

// --- delete page
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==20){
        $delid=$_POST['delid'];
        $delimg=$_POST['delimg'];
        $delbcimg=$_POST['delbcimg'];
        if(!empty($delImg)){
            if(file_exists('../public/uploads/page/'.$delImg)){
                unlink('../public/uploads/page/'.$delImg);
            }
        }
        if(!empty($delbcimg)){
            if(file_exists('../public/uploads/page/'.$delbcimg)){
                unlink('../public/uploads/page/'.$delbcimg);
            }
        }
        $sql_cat_del="DELETE FROM `page` WHERE id='".$delid."'";
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>204));
    }
}
// --- end

// --- delete post category
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==17){
        $delId=$_POST['delId'];
        $delImg=$_POST['delImg'];
        $querycatproductsearch=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `id` FROM `products` WHERE cat_ids LIKE '%".'"'.$delId.'"'."%'"));
        if(empty($querycatproductsearch)){
            $sql_cat_del="DELETE FROM `post_categories` WHERE id='".$delId."'";
            if(!empty($delImg)){
                if(file_exists('../public/uploads/post/'.$delImg)){
                    unlink('../public/uploads/post/'.$delImg);
                }
            }
            mysqli_query($conn,$sql_cat_del);
            echo json_encode(array('Code'=>204));
        }else{
            echo json_encode(array('Code'=>226));
        }
    }
}
// --- end delete post category

// --- delete post
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==18){
        $delId=$_POST['delId'];
        $delbcimg=$_POST['delbcimg'];
        $deldisplayimg=$_POST['deldisplayimg'];
        if(!empty($deldisplayimg)){
            if(file_exists('../public/uploads/post/'.$deldisplayimg)){
                unlink('../public/uploads/post/'.$deldisplayimg);
            }
        }
        if(!empty($delbcimg)){
            if(file_exists('../public/uploads/post/'.$delbcimg)){
                unlink('../public/uploads/post/'.$delbcimg);
            }
        }
        $sql_cat_del="DELETE FROM `post` WHERE id='".$delId."'";
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>232));
    }
}
// --- end delete post

// --- add banner
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==21){
        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/banners/".$e_img)){
                        unlink("../public/uploads/banners/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/banners/".$filename);
            }else{
                $filename=$e_img;
            }
        }
        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        $category_id=$_POST['category_id'];
        $status=$_POST['ban_status'];
        $sort_sr=$_POST['sort_sr'];
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `banners` SET `category_id`='".$category_id."', `content`='".$content."', `alt`='".$alt."', `status`='".$status."', `sort_sr`='".$sort_sr."', `image`='".$filename."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>203));
        }else{
            $sql_cat="UPDATE `banners` SET `category_id`='".$category_id."', `content`='".$content."', `alt`='".$alt."', `status`='".$status."', `sort_sr`='".$sort_sr."', `image`='".$filename."'
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>204));
        }
    }
}
// --- end

// --- delete banner
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==22){
        $delid=$_POST['delid'];
        $delimg=$_POST['delimg'];
        if(!empty($delimg)){
            if(file_exists('../public/uploads/banners/'.$delimg)){
                unlink('../public/uploads/banners/'.$delimg);
            }
        }
        $sql_cat_del="DELETE FROM `banners` WHERE id='".$delid."'";
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>204));
    }
}
// --- end

// --- add category catalog
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==23){
        $category_id=$_POST['category_id'];
        $chkslug=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `category_id` FROM `category_catalog` WHERE `category_id`='".$category_id."' AND `id`!='".$_POST['e_id']."'"));
        if(!empty($chkslug)){
            echo json_encode(array('Code'=>206));
            die;
        }

        $e_logo=$_POST['e_logo'];
        if(isset($_FILES['logo'])){
            $image_logo = pathinfo($_FILES['logo']['name'], PATHINFO_FILENAME);
            if(!empty($image_logo)){
                // Validate file size
                $fileSize = $_FILES['logo']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>219));
                    die;
                }
                if(isset($e_logo)&&!empty($e_logo)){
                    if(file_exists("../public/uploads/category_catalog/".$e_logo)){
                        unlink("../public/uploads/category_catalog/".$e_logo);
                    }
                }
                $file=$_FILES['logo']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $logoname=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["logo"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/category_catalog/".$logoname);
            }else{
                $logoname=$e_logo;
            }
        }

        $e_favicon=$_POST['e_favicon']; 
        if(isset($_FILES['favicon'])){
            $backmgfilename = pathinfo($_FILES['favicon']['name'], PATHINFO_FILENAME);
            if(!empty($backmgfilename)){
                // Validate file size
                $fileSize = $_FILES['favicon']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>220));
                    die;
                }
                if(isset($e_favicon)&&!empty($e_favicon)){
                    if(file_exists("../public/uploads/category_catalog/".$e_favicon)){
                        unlink("../public/uploads/category_catalog/".$e_favicon);
                    }
                }
                $filebackimg=$_FILES['favicon']['name'];
                $ext = pathinfo($filebackimg, PATHINFO_EXTENSION);
                $faviconname=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["favicon"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/category_catalog/".$faviconname);
            }else{
                $faviconname=$e_favicon;
            }
        }
        $mobiles=serialize($_POST['mobiles']);
        $emails=serialize($_POST['emails']);
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $address=mysqli_real_escape_string($conn,$_POST['address']);
        $iframe_link=mysqli_real_escape_string($conn,$_POST['iframe_link']);
        $map_link=mysqli_real_escape_string($conn,$_POST['map_link']);
        $logo_alt=mysqli_real_escape_string($conn,$_POST['logo_alt']);
        $favicon_alt=mysqli_real_escape_string($conn,$_POST['favicon_alt']);
        // Social Links
        $facebook=mysqli_real_escape_string($conn,$_POST['facebook']);
        $instagram=mysqli_real_escape_string($conn,$_POST['instagram']);
        $twitter=mysqli_real_escape_string($conn,$_POST['twitter']);
        $youtube=mysqli_real_escape_string($conn,$_POST['youtube']);
        $linkedin=mysqli_real_escape_string($conn,$_POST['linkedin']);
        $pinterest=mysqli_real_escape_string($conn,$_POST['pinterest']);
        // Mail Setup
        $to_mail=mysqli_real_escape_string($conn,$_POST['to_mail']);
        $cc_mail=serialize($_POST['cc_mail']);
        $bcc_mail=serialize($_POST['bcc_mail']);
        
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `category_catalog` SET `category_id`='".$category_id."', `content`='".$content."', `mobiles`='".$mobiles."', `emails`='".$emails."', 
            `address`='".$address."', `iframe_link`='".$iframe_link."', `map_link`='".$map_link."', 
            `logo`='".$logoname."', `logo_alt`='".$logo_alt."', `favicon`='".$faviconname."', `favicon_alt`='".$favicon_alt."', 
            `facebook`='".$facebook."', `instagram`='".$instagram."', `twitter`='".$twitter."', 
            `youtube`='".$youtube."', `linkedin`='".$linkedin."', `pinterest`='".$pinterest."',
            `to_mail`='".$to_mail."', `cc_mail`='".$cc_mail."', `bcc_mail`='".$bcc_mail."'";
        }else{
            $sql_cat="UPDATE `category_catalog` SET `category_id`='".$category_id."', `content`='".$content."', `mobiles`='".$mobiles."', `emails`='".$emails."', 
            `address`='".$address."', `iframe_link`='".$iframe_link."', `map_link`='".$map_link."', 
            `logo`='".$logoname."', `logo_alt`='".$logo_alt."', `favicon`='".$faviconname."', `favicon_alt`='".$favicon_alt."',  
            `facebook`='".$facebook."', `instagram`='".$instagram."', `twitter`='".$twitter."', 
            `youtube`='".$youtube."', `linkedin`='".$linkedin."', `pinterest`='".$pinterest."',
            `to_mail`='".$to_mail."', `cc_mail`='".$cc_mail."', `bcc_mail`='".$bcc_mail."'
            WHERE `id`='".$_POST['e_id']."'";
        }
        mysqli_query($conn,$sql_cat);
        echo json_encode(array('Code'=>218));
    }
}
// --- end

// --- delete category catalog
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==24){
        $delid=$_POST['delid'];
        $dellogo=$_POST['dellogo'];
        $delfavicon=$_POST['delfavicon'];
        if(!empty($dellogo)){
            if(file_exists('../public/uploads/category_catalog/'.$dellogo)){
                unlink('../public/uploads/category_catalog/'.$dellogo);
            }
        }
        if(!empty($delfavicon)){
            if(file_exists('../public/uploads/category_catalog/'.$delfavicon)){
                unlink('../public/uploads/category_catalog/'.$delfavicon);
            }
        }
        $sql_cat_del="DELETE FROM `category_catalog` WHERE id='".$delid."'";
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>204));
    }
}
// --- end

// --- add testimonial
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==25){
        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/testimonial/".$e_img)){
                        unlink("../public/uploads/testimonial/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/testimonial/".$filename);
            }else{
                $filename=$e_img;
            }
        }
        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $designation=mysqli_real_escape_string($conn,$_POST['designation']);
        $rating=mysqli_real_escape_string($conn,$_POST['rating']);
        $content=mysqli_real_escape_string($conn,$_POST['content']);
        $status=$_POST['test_status'];
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `testimonial` SET `name`='".$name."', `designation`='".$designation."', `rating`='".$rating."', `content`='".$content."', `alt`='".$alt."', `image`='".$filename."', `status`='".$status."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>203));
        }else{
            $sql_cat="UPDATE `testimonial` SET `name`='".$name."', `designation`='".$designation."', `rating`='".$rating."', `content`='".$content."', `alt`='".$alt."', 
            `image`='".$filename."', `status`='".$status."'
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>204));
        }
    }
}
// --- end

// --- delete testimonial
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==26){
        $delid=$_POST['delid'];
        $delimg=$_POST['delimg'];
        if(!empty($delimg)){
            if(file_exists('../public/uploads/testimonial/'.$delimg)){
                unlink('../public/uploads/testimonial/'.$delimg);
            }
        }
        $sql_cat_del="DELETE FROM `testimonial` WHERE id='".$delid."'";
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>204));
    }
}
// --- end

// --- add all purpose
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==27){
        $e_img=$_POST['e_img'];        
        if(isset($_FILES['image'])){
            $image_filename = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            if(!empty($image_filename)){
                if(isset($e_img)&&!empty($e_img)){
                    if(file_exists("../public/uploads/all_purpose/".$e_img)){
                        unlink("../public/uploads/all_purpose/".$e_img);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['image']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['image']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $filename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["image"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/all_purpose/".$filename);
            }else{
                $filename=$e_img;
            }
        }

        $e_thumbnail=$_POST['e_thumbnail'];        
        if(isset($_FILES['thumbnail'])){
            $thumbnail_filename = pathinfo($_FILES['thumbnail']['name'], PATHINFO_FILENAME);
            if(!empty($thumbnail_filename)){
                if(isset($e_thumbnail)&&!empty($e_thumbnail)){
                    if(file_exists("../public/uploads/all_purpose/".$e_thumbnail)){
                        unlink("../public/uploads/all_purpose/".$e_thumbnail);
                    }
                }
                // Validate file size
                $fileSize = $_FILES['thumbnail']['size'];
                if ($fileSize > MAX_FILE_SIZE) {
                    echo json_encode(array('Code'=>205));
                    die;
                }
                $file=$_FILES['thumbnail']['name'];
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                $thumbnailfilename=time().rand(1111,9999).'.'.$ext;
                $tmp_name = $_FILES["thumbnail"]["tmp_name"];
                move_uploaded_file($tmp_name, "../public/uploads/all_purpose/".$thumbnailfilename);
            }else{
                $thumbnailfilename=$e_thumbnail;
            }
        }

        $alt=mysqli_real_escape_string($conn,$_POST['alt']);
        $thumbnail_alt=mysqli_real_escape_string($conn,$_POST['thumbnail_alt']);
        $category_id=$_POST['category_id'];
        $status=$_POST['data_status'];
        $link=mysqli_real_escape_string($conn,$_POST['link']);
        if(empty($_POST['e_id'])){
            $sql_cat="INSERT INTO `all_purpose` SET `category_id`='".$category_id."', `link`='".$link."', 
            `alt`='".$alt."', `image`='".$filename."', `thumbnail_alt`='".$thumbnail_alt."', `thumbnail`='".$thumbnailfilename."', `status`='".$status."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>203));
        }else{
            $sql_cat="UPDATE `all_purpose` SET `category_id`='".$category_id."', `link`='".$link."', 
            `alt`='".$alt."', `image`='".$filename."', `thumbnail_alt`='".$thumbnail_alt."', `thumbnail`='".$thumbnailfilename."', `status`='".$status."'
            WHERE `id`='".$_POST['e_id']."'";
            $result=mysqli_query($conn,$sql_cat);
            echo json_encode(array('Code'=>204));
        }
    }
}
// --- end

// --- delete all purpose
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==28){
        $delid=$_POST['delid'];
        $delimg=$_POST['delimg'];
        if(!empty($delimg)){
            if(file_exists('../public/uploads/all_purpose/'.$delimg)){
                unlink('../public/uploads/all_purpose/'.$delimg);
            }
        }
        $sql_cat_del="DELETE FROM `all_purpose` WHERE id='".$delid."'";
        mysqli_query($conn,$sql_cat_del);
        echo json_encode(array('Code'=>204));
    }
}
// --- end

// --- common delete without image image
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==11){
        $id=$_POST['id'];
        $table=$_POST['table'];
        $fieldname=$_POST['fieldname'];
        $query="DELETE FROM `$table` WHERE $fieldname='".$id."'";
        mysqli_query($conn,$query);
        echo json_encode(array('Code'=>222));
    }
}
// --- end

// --- common update image
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==7){
        $delid=$_POST['delid'];
        $delimg=$_POST['delimg'];
        $delfield=$_POST['delfield'];
        $tablename=$_POST['tablename'];
        $folder=$_POST['folder'];
        if(!empty($delimg)){
            if(file_exists('../public/uploads/'.$folder.'/'.$delimg)){
                unlink('../public/uploads/'.$folder.'/'.$delimg);
            }
        }
        mysqli_query($conn,"UPDATE $tablename SET $delfield='' WHERE id='".$delid."'");
        echo json_encode(array('Code'=>216));
    }
}
// --- end common update image

// --- common delete image
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==6){
        $delid=$_POST['delid'];
        $delimg=$_POST['delimg'];
        $delfield=$_POST['delfield'];
        $tablename=$_POST['tablename'];
        $folder=$_POST['folder'];
        if(!empty($delimg)){
            if(file_exists('../public/uploads/'.$folder.'/'.$delimg)){
                unlink('../public/uploads/'.$folder.'/'.$delimg);
            }
        }
        mysqli_query($conn,"DELETE FROM $tablename WHERE $delfield='".$delid."'");
        echo json_encode(array('Code'=>215));
    }
}
// --- end common delete image

// --- common category status
if($_POST){
    if(isset($_POST['type'])&&$_POST['type']==8){
        $tablename=$_POST['tablename'];
        $fieldname=$_POST['fieldname'];
        $status=$_POST['status'];
        $id=$_POST['id'];
        $query="UPDATE `$tablename` SET `$fieldname`='".$status."' WHERE id='".$id."'";
        mysqli_query($conn,$query);
        echo json_encode(array('Code'=>217));
    }
}
// --- end common category status
?>