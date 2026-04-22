<?php include "config/config.php"; ?>
<?php
$activelink="blog";

if(isset($_GET['slug'])){
  $slug=$_GET['slug'];
  $getdata=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `post_categories` WHERE `slug`='".$slug."'"));
  $data=mysqli_query($conn,"SELECT * FROM post WHERE cat_ids LIKE '%".'"'.$getdata['id'].'"'."%' AND date <= CURDATE() AND `status`=1 ORDER BY `id` DESC");

  // Meta Tags
  $meta_title=$getdata['meta_title'];
  $meta_keyword=$getdata['meta_keyword'];
  $meta_desc=$getdata['meta_desc'];
  $canonical=base_url.'blog/'.$getdata['slug'];
}else{
  $data=mysqli_query($conn,"SELECT * FROM post WHERE date <= CURDATE() AND `status`=1 ORDER BY `id` DESC");
  $arrayurl=(explode('/',$_SERVER['REQUEST_URI']));
  $lastKey = array_key_last($arrayurl);
  $lastValue = $arrayurl[$lastKey];
  $metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='".$lastValue."'"));
  if(!empty($metatags)){
    // Meta Tags
    $meta_title=$metatags['meta_title'];
    $meta_keyword=$metatags['meta_keyword'];
    $meta_desc=$metatags['meta_desc'];
    $canonical=base_url.'blog';
  }
}
?>
<?php include "components/front/front_header.php"; ?>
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
</style>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<?php include "components/front/front_upper_header.php"; ?>

<div class="breadcrumb-wrapper section-padding bg-cover" style="background-image: url('<?php echo base_url.'public/static/blog-breadcrumb.webp'; ?>');">
    <div class="container">
        <div class="page-heading">
            <div class="breadcrumb-sub-title text-center">
                <h1 class="wow fadeInUp" data-wow-delay=".3s">Blog</h1>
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
    
    
<!-- News Section Start -->
<section class="news-section-section section-padding fix">
    <div class="container">
        <div class="row g-4">
            <?php if($data->num_rows > 0){ ?>
            <?php foreach($data as $post){ ?>
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="news-card-items mt-0 p-2">
                    <div class="news-thumb">
                        <a href="<?php echo base_url.'blog/'.$post['slug']; ?>">
                        <?php if(!empty($post['image'])){ ?>
                        <img src="<?php echo base_url.'public/uploads/post/'.$post['image']; ?>" class="img-fluid" alt="<?php echo $post['alt']; ?>">
                        <?php }else{ ?>
                        <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" class="img-fluid" alt="<?php echo $post['alt']; ?>">
                        <?php } ?>
                        </a>
                        <div class="news-date">
                            <span><?php echo date("d", strtotime($post['date'])); ?></span>
                            <span><?php echo date("M", strtotime($post['date'])); ?></span>
                        </div>
                    </div>
                    <div class="news-content p-3">
                        <div class="news-tag d-flex">
                            <a href="<?php echo base_url.'blog/'.$post['slug']; ?>"><?php echo $post['author']; ?></a>
                        </div>
                        <h3><a href="<?php echo base_url.'blog/'.$post['slug']; ?>"><?php echo $post['name']; ?></a></h3>
                        <p>
                            <?php echo $post['tag_line']; ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php }else{ ?>
              <div class="col-12 text-center">
                  <h4>No Post Found!</h4>
                </div>
            <?php } ?>
            
        </div>
    </div>
</section>
    


<?php include "components/front/front_footer_script.php"; ?>
<?php include "components/front/front_footer.php"; ?>