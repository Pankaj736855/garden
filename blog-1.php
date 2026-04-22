<?php include "config/config.php"; ?>
<?php
$activelink="blog";

if(isset($_GET['slug'])){
  $slug=$_GET['slug'];
  $data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `post` WHERE `slug`='".$slug."'"));
}
if(empty($data)){
    redirectFront(base_url);
}
$pcategories=mysqli_query($conn,"SELECT * FROM `post_categories` WHERE `status`=1 ORDER BY `name` ASC");
$latestpost=mysqli_query($conn,"SELECT * FROM `post` WHERE `status`=1 ORDER BY `name` ASC LIMIT 0,4");
?>
<?php
$meta_title=$data['meta_title'];
$meta_keyword=$data['meta_keyword'];
$meta_desc=$data['meta_desc'];
$canonical=base_url.'blog/'.$data['slug'];
?>
<?php include "components/front/front_header.php"; ?>
<?php echo $data['head_codes']; ?>
<style>
.header-section-2 {
	position: relative;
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
font {
	font-family: "Satoshi", sans-serif !important;
}
</style>
<?php include "components/front/front_body.php"; ?>
<?php echo $data['body_codes']; ?>
<?php include "components/front/front_upper_header.php"; ?>

<?php if(empty($data['bc_img'])){ ?>
<style>
.breadcrumb-wrapper.section-padding.bg-cover {
	background: #f38934;
}
</style>
<?php } ?>
<div class="breadcrumb-wrapper section-padding bg-cover" style="background-image: url('<?php echo base_url.'public/uploads/post/'.$data['bc_img']; ?>');">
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
                        Blog
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
    
<!--<< Blog Wrapper Here >>-->
    <section class="blog-wrapper news-wrapper section-padding">
        <div class="container">
            <div class="news-area">
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="blog-post-details border-wrap mt-0">
                            <div class="single-blog-post post-details mt-0">
                                <div class="post-content pt-0">
                                    <?php if(!empty($data['image'])){ ?>
                                        <img src="<?php echo base_url.'public/uploads/post/'.$data['image']; ?>" class="img-fluid single-post-image" alt="<?php echo $data['alt']; ?>">
                                      <?php }else{ ?>
                                        <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" class="img-fluid single-post-image" alt="<?php echo $data['alt']; ?>">
                                      <?php } ?>
                                    <div class="post-meta mt-3">
                                        <?php if(!empty($data['author'])){ ?>
                                        <span><i class="fal fa-user"></i><?php echo $data['author']; ?></span>
                                        <?php } ?>
                                    </div>
                                    <?php echo $data['content']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="main-sidebar">

                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h4>Latest Blogs</h4>
                                </div>
                                <div class="popular-posts">
                                    <?php foreach($latestpost as $lpost){ ?>
                                    <div class="single-post-item">
                                        <div class="thumb bg-cover" style="background-image: url(<?php echo base_url.'public/uploads/post/'.$lpost['image']; ?>);"></div>
                                        <div class="post-content">
                                            <h5><a href="<?php echo base_url.'blog/'.$lpost['slug']; ?>">
                                                <?php echo $lpost['name']; ?></a></h5>
                                            <div class="post-date">
                                                <i class="far fa-calendar-alt"></i><?php echo date("M, d Y", strtotime($lpost['date'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<?php include "components/front/front_footer_script.php"; ?>
<?php include "components/front/front_footer.php"; ?>