<?php include "config/config.php"; ?>
<?php
if(isset($_GET['slug'])){
  $slug=$_GET['slug'];
  $data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `page` WHERE `slug`='".$slug."'"));
}
?>
<?php
if(!empty($data)){
	$activelink="page";
	$meta_title=$data['meta_title'];
	$meta_keyword=$data['meta_keyword'];
	$meta_desc=$data['meta_desc'];
	$canonical=base_url.$data['slug'];
}else{
	redirectFront(base_url.'404');
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo $data['head_codes']; ?>
<style>
.header-section-2 {
	position: relative;
}
.logo img {
	width: 128px;
}
.header-1.style-3 .header-main .main-menu ul li a {
	color: var(--header);
}
.header-1.style-3 .header-right .search-icon {
	color: var(--black);
}
.insersec {
	background-image: linear-gradient(80deg, #FF6B66 0%, #FEC281 100%);
}
h1{
    font-size: 50px;
    margin-top: 20px;
}
h2{
    font-size: 40px;
     margin-top: 20px;
}
h3{
    font-size: 30px;
     margin-top: 20px;
}
</style>
<?php include "components/front/front_body.php"; ?>
<?php echo $data['body_codes']; ?>
<?php include "components/front/front_upper_header.php"; ?>

<?php if(!empty($data['bc_img'])){ ?>
<div class="breadcrumb-wrapper section-padding bg-cover" style="background-image: url('<?php echo base_url.'public/uploads/page/'.$data['bc_img']; ?>');">
    <div class="container">
        <div class="page-heading">
            <div class="breadcrumb-sub-title text-center">
                <h1 class="wow fadeInUp" data-wow-delay=".3s"><?php echo $data['name']; ?></h1>
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                    <li>
                        <a href="<?php echo base_url; ?>">
                        Home
                        </a>
                    </li>
                    <li>
                        <i class="fal fa-minus"></i>
                    </li>
                    <li>
                        <?php echo $data['name']; ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php }else{ ?>
<style>
#header-sticky {
	border-bottom: 1px solid #eee;
}
.header-1.style-3 .header-main .main-menu ul li a {
	color: #000;
}
.header-1.style-3 .header-right .search-icon {
	color: #000;
}
</style>
<?php } ?>


<section class="about-section-2 section-padding fix">
    <div class="container">
        <div class="about-wrapper-2">
            <?php echo $data['content']; ?>
        </div>
    </div>
</section>

<?php include "components/front/front_footer_script.php"; ?>
<?php include "components/front/front_footer.php"; ?>