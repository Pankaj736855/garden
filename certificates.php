<?php include "config/config.php"; ?>
<?php
$activelink="certificates";
$arrayurl=(explode('/',$_SERVER['REQUEST_URI']));
$lastKey = array_key_last($arrayurl);
$lastValue = $arrayurl[$lastKey];
$metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='".$lastValue."'"));
if(!empty($metatags)){
  // Meta Tags
  $meta_title=$metatags['meta_title'];
  $meta_keyword=$metatags['meta_keyword'];
  $meta_desc=$metatags['meta_desc'];
  $canonical=base_url.'certificates';
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
<?php include "components/front/front_upper_header.php"; ?>

<!-- Breadcrumb Wrapper Start -->
<div class="breadcrumb-section section-bg-2">
    <div class="container-fluid">
        <div class="breadcrumb-wrapper bg-cover"
            style="background-image: url('<?php echo base_url.'public/static/page-header-bg-1-1.jpg'; ?>');">
            <!--<div class="flower-shape">-->
            <!--    <img src="https://devsaidul.com/ui/prinoz-gsap/assets/img/flower-shape.png" alt="img">-->
            <!--</div>-->
            <!--<div class="star-shape">-->
            <!--    <img src="https://devsaidul.com/ui/prinoz-gsap/assets/img/star-shape.png" alt="img">-->
            <!--</div>-->
            <div class="container">
                <div class="page-heading center">
                    <h6>Wonderpac India</h6>
                    <h1 class="text-white">Certificates</h1>
                </div>
            </div>
        </div>
    </div>
</div>

    
    
<section class="project-details-section fix section-padding">
    <div class="container">
        <div class="row g-4">
            
            <?php 
            $certificates = mysqli_query(
                $conn,
                "SELECT * FROM `all_purpose` 
                 WHERE `category_id`='3' 
                   AND `status`=1 
                   AND `image` IS NOT NULL 
                   AND `image` <> '' 
                   AND `image` <> '0'"
            );
            ?>

            <?php if($certificates->num_rows > 0){ ?>
            <?php foreach($certificates as $certificate){ ?>
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="project-box-items-3 border">
                    <div class="thumb">
                        <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/all_purpose/'.$certificate['image']; ?>">
                            <img src="<?php echo base_url.'public/uploads/all_purpose/'.$certificate['image']; ?>" class="img-fluid" alt="<?php echo $certificate['alt']; ?>">
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php }else{ ?>
                <div class="col-12 text-center">
                    <h5 class="text-muted">No Data Found!</h5>
                </div>
            <?php } ?>
            
        </div>
    </div>
</section>
    
    


<?php include "components/front/front_footer_script.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
<script>
    Fancybox.bind('[data-fancybox="gallery"]', {
        Thumbs: {
            Carousel: {
                fill: false,
                center: true,
            },
        },
    });
</script>
<?php include "components/front/front_footer.php"; ?>