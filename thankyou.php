<?php include "config/config.php"; ?>
<?php
$activelink="about";
$arrayurl=(explode('/',$_SERVER['REQUEST_URI']));
$lastKey = array_key_last($arrayurl);
$lastValue = $arrayurl[$lastKey];
$metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='".$lastValue."'"));
if(!empty($metatags)){
  // Meta Tags
  $meta_title=$metatags['meta_title'];
  $meta_keyword=$metatags['meta_keyword'];
  $meta_desc=$metatags['meta_desc'];
  $canonical=base_url.'thankyou';
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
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
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<?php include "components/front/front_upper_header.php"; ?>
    

    <section class="service-section fix section-padding">
        <div class="container">
            <div class="row">
                    <div class="col-lg-12">
                        <div class="content text-center">
                            <h1 class="not-found text-upper font-farmhouse">
                                Thank you for contacting us.
                            </h1>
                            <p class="desc font-snowfall my-3">
                                We will review your inquiry and get back to you as soon as possible.
                            </p>

                            <a href="<?php echo base_url; ?>" class="theme-btn wow fadeInUp" data-wow-delay=".3s">Back To Homepage</a>
                        </div>
                    </div>
                </div>
        </div>
    </section>


    
    
<?php include "components/front/front_footer_script.php"; ?>
<?php include "components/front/front_footer.php"; ?>
