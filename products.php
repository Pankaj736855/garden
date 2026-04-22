<?php include "config/config.php"; ?>
<?php
$activelink="products";
if(isset($_GET['slug'])){
    $slug=$_GET['slug'];
    $singlecategory=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `categories` WHERE `slug`='".$slug."' AND `status`=1"));
    if(empty($singlecategory)){
        redirectFront(base_url);
    }
    $products=mysqli_query($conn,"SELECT * FROM `products` WHERE `status`=1 AND cat_ids LIKE '%".'"'.$singlecategory['id'].'"'."%' ORDER BY `seriesnum` ASC");
    
    $meta_title=$singlecategory['meta_title'];
    $meta_keyword=$singlecategory['meta_keyword'];
    $meta_desc=$singlecategory['meta_desc'];
    $metatags=$singlecategory;
    $canonical=base_url.'products/'.$singlecategory['slug'];
}else if(isset($_GET['p'])){
    $p=$_GET['p'];
    $products=mysqli_query($conn,"SELECT * FROM `products` WHERE `status`=1 AND `name` LIKE '%".$p."%'");
    $meta_title="Search - Namaste Jee";
    $meta_keyword="Search";
    $meta_desc="Search";
    $canonical=base_url.'search?p='.$p;
}else{
    $products=mysqli_query($conn,"SELECT * FROM `products` WHERE `status`=1 AND `featured_status` IS NULL ORDER BY `seriesnum` ASC");
    $arrayurl=(explode('/',$_SERVER['REQUEST_URI']));
    $lastKey = array_key_last($arrayurl);
    $lastValue = $arrayurl[$lastKey];
    $metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='".$lastValue."'"));
    if(!empty($metatags)){
        $meta_title=$metatags['meta_title'];
        $meta_keyword=$metatags['meta_keyword'];
        $meta_desc=$metatags['meta_desc'];
        $canonical=base_url.'products';
    }
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<?php include "components/front/front_upper_header.php"; ?>

<!-- Breadcrumb Wrapper Start -->
<div class="breadcrumb-section section-bg-2">
    <div class="container-fluid">
        <?php if(empty($singlecategory['bc_image'])){ ?>
            <div class="breadcrumb-wrapper bg-cover" style="background-image: url('<?php echo base_url.'public/static/page-header-bg-1-1.jpg'; ?>');">
        <?php }else{ ?>
            <div class="breadcrumb-wrapper bg-cover" style="background-image: url('<?php echo base_url.'public/uploads/category/'.$singlecategory['bc_image']; ?>');">
        <?php } ?>
            <div class="container">
                <div class="page-heading center">
                    <h6>Wonderpac India</h6>
                    <h1>
                        <?php if(isset($_GET['slug'])){ ?>
                            <?php echo $singlecategory['name']; ?>
                        <?php }else if(isset($_GET['p'])){ ?>
                            Search : "<?php echo $_GET['p']; ?>"
                        <?php }else{ ?>
                            Products
                        <?php } ?>
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Shop Page Section Start -->
<section class="shop-page-section fix section-padding section-bg-2">
    <div class="container">
        <div class="row g-4">
            <div class="col-xl-12 col-lg-12">
                <div class="woocommerce-notices-wrapper wow fadeInUp py-2" data-wow-delay=".3s">
                    <p class="mt-4">Showing <span><?php echo $products->num_rows; ?></span> Products</p>
                    <div class="form-clt">
                        <?php if(isset($_GET['slug'])){ ?>
                            <?php echo $singlecategory['name']; ?>
                        <?php }else if(isset($_GET['p'])){ ?>
                            Search : "<?php echo $_GET['p']; ?>"
                        <?php }else{ ?>
                            <!-- Products -->
                        <?php } ?>
                    </div>
                </div>
                <div class="row">
                    
                    <?php foreach($products as $product){  ?>
                    <div class="col-xl-3 col-lg-4 col-md-3 mb-4 wow fadeInUp" data-wow-delay=".2s">
                        <a href="<?php echo base_url.'product/'.$product['slug']; ?>">
                        <div class="feature-product-items-2">
                            <div class="product-image">
                                <img src="<?php echo base_url.'public/uploads/products/'.$product['display_img']; ?>" alt="<?php echo $product['display_img_alt'] ?>">
                            </div>
                            <div class="product-content">
                                <h5 class="text-center"><?php echo $product['name']; ?></h5>
                            </div>
                        </div>
                        </a>
                    </div>
                    <?php } ?>
                        
                </div>
                <!--<div class="page-nav-wrap mt-5 text-center">-->
                <!--    <ul>-->
                <!--        <li><a class="page-numbers" href="#"><i class="fa-solid fa-chevrons-left"></i></a></li>-->
                <!--        <li><a class="page-numbers" href="#">1</a></li>-->
                <!--        <li><a class="page-numbers" href="#">2</a></li>-->
                <!--        <li><a class="page-numbers" href="#">3</a></li>-->
                <!--        <li><a class="page-numbers" href="#"><i class="fa-solid fa-chevrons-right"></i></a></li>-->
                <!--    </ul>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</section>

<?php include "components/front/front_footer_script.php"; ?>
<?php include "components/front/front_footer.php"; ?>