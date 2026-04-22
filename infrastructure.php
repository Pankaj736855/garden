<?php include "config/config.php"; ?>
<?php
$activelink="infrastructure";
$arrayurl=(explode('/',$_SERVER['REQUEST_URI']));
$lastKey = array_key_last($arrayurl);
$lastValue = $arrayurl[$lastKey];
$metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='".$lastValue."'"));
if(!empty($metatags)){
  // Meta Tags
  $meta_title=$metatags['meta_title'];
  $meta_keyword=$metatags['meta_keyword'];
  $meta_desc=$metatags['meta_desc'];
  $canonical=base_url.'infrastructure';
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
<style>
.header-1.style-3 .header-main .main-menu ul li a {
	color: var(--header);
}
.header-1.style-3 .header-right .search-icon {
	color: var(--black);
}
.header-section-2 {
	position: relative;
}
.myul li {
	list-style: inside;
}
</style>
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
<?php include "components/front/front_upper_header.php"; ?>

<!--<< Breadcrumb Section Start >>-->
<div class="breadcrumb-wrapper section-padding bg-cover" style="background-image: url('<?php echo base_url.'public/static/infrastructure-breadcrumb.jpg'; ?>');">
    <div class="container">
        <div class="page-heading">
            <div class="breadcrumb-sub-title text-center">
                <h1 class="wow fadeInUp text-dark" data-wow-delay=".3s">Infrastructure</h1>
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
                        Infrastructure
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="good-quality-section fix section-padding bg-cover">
    <div class="container">
        <div class="good-quality-wrapper">
            <div class="row g-4">
                
                <div class="col-lg-6">
                    <div class="good-quality-content">
                        <div class="section-title">
                            <h2 class="split-text right">
                                Excellent printing builds impactful packaging that draws attention, builds trust &amp; supports overall brand identity!
                            </h2>
                        </div>
                        <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            At our advanced infrastructure, we design bags &amp; pouches that provide accuracy, uniformity and
                            strong brand representation through world-class printing and packaging technology. We make
                            sure that our rice BOPP bags, laminated pouches, PP woven bags and other packaging types
                            meet the required clarity, strength and high-quality finish required by modern brands. From the
                            selecting of raw materials to the ultimate printed output, each part of manufacturing shows our
                            strong dedication to quality, innovation and efficiency.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="quality-image reveal fix">
                        <img src="<?php echo base_url.'public/static/Excellentprinti.jpg'; ?>" alt="Excellent printing">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="good-quality-section fix section-padding bg-cover pt-0">
    <div class="container">
        <div class="good-quality-wrapper">
            <div class="row g-4">
                <div class="col-lg-12 d-flex align-items-center">
                    <div class="good-quality-content text-center mx-auto">
                        <div class="section-title">
                            <h3 class="split-text right mb-3">
                                Advanced Printing Capabilities
                            </h3>
                            <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            Printing is the mainstay of our business and we invest in technology that gives design a finishing touch with flawless definition.
                        </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 ">
                    <div class="good-quality-content">
                        
                        <p><b class="text-dark">Printing Machine</b></p>
                        <p>We have high-speed flexographic and rotogravure printing machines which provide sharp graphics, precise color registration and long-lasting print quality. These types of machines suit well with rice BOPP bags, laminated pouches and other flexible packaging, and the visual appearance and branding are excellent. </p>
                        
                        <p><b class="text-dark">Pouching Machine</b></p>
                        <p>We have latest pouching machines that allow automated cutoff, sealing and pouching of materials as specified and trimmed with a smooth finish. These machines can accommodate large volume production and also offer precision and uniformity in each pouch. </p>
                        
                        <p><b class="text-dark">Extrusion Plant Machine </b></p>
                        <p>Our hi-tech extrusion plant machines produce high strength and consistent films that provide a stable foundation of printing and lamination. Controlled processing is used to ensure uniformity of material, durability, and food grade packaging and FMCG utilization. </p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>
    

   <section class="good-quality-section fix section-padding bg-cover" style="background-image: url('<?php echo base_url.'public/static/Quality-Controlbgbg.webp'; ?>');">
        <div class="container">
            <div class="good-quality-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="good-quality-content">
                            <div class="section-title">
                                <h3 class="split-text right text-white">
                                    Specialized Production Setup
                                </h3>
                                <p class="text-white mt-2">Our production unit is carefully designed to sustain quality, hygiene and productivity through various packaging requirements.</p>
                            </div>
                            <ul class="list wow fadeInUp mt-3" data-wow-delay=".5s">
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    High-tech productions of PP, HDPE and laminated woven bags.
                                </li>
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    Extra efficient extrusion machines to maintain consistency of film and strength of material.
                                </li>
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    Automated dimensional accuracy cutting and sealing and merging lines.
                                </li>
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    Regulated conditions that fit food grade packaging.
                                </li>
                            </ul>
                            
                            <p class="text-white mt-2">Superior bonding and lamination for products such as rice, grains, FMCG, adhesives, pesticides, and diapers.</p>
                        </div>
                    </div>
                     <div class="col-lg-6">
                        <div class="good-quality-content">
                            <div class="section-title">
                                <h3 class="split-text right text-white">
                                    What Makes Our Infrastructure Brand-Ready?
                                </h3>
                            </div>
                            <ul class="list wow fadeInUp mt-3" data-wow-delay=".5s">
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    High volume, high precision production technology
                                </li>
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    Uninterrupted print quality which enhances brand loyalty
                                </li>
                                <li class="text-white">
                                    <i class="far fa-check-circle"></i>
                                    Ability to fulfill tailor-made demands promptly and precisely
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
<section class="project-details-section fix section-padding">
    <div class="container">
        <div class="row g-4">
            
            <?php 
            $infrastructures = mysqli_query(
                $conn,
                "SELECT * FROM `all_purpose` 
                 WHERE `category_id`='1' 
                   AND `status`=1"
            );
            ?>

            <?php if($infrastructures->num_rows > 0){ ?>
            <?php foreach($infrastructures as $infrastructure){ ?>
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="project-box-items-3 border">
                    <div class="thumb">
                        <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/all_purpose/'.$infrastructure['image']; ?>">
                        <img src="<?php echo base_url.'public/uploads/all_purpose/'.$infrastructure['image']; ?>" class="img-fluid" alt="<?php echo $infrastructure['alt']; ?>">
                        </a>
                        <div class="content text-center" style="background-color: transparent;">
                            <!--<h3><a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/all_purpose/'.$infrastructure['image']; ?>"><?php echo $infrastructure['alt']; ?></a></h3>-->
                            <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/all_purpose/'.$infrastructure['image']; ?>" class="icon"><i class="far fa-search-plus"></i></a>
                        </div>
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