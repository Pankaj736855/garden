<?php include "config/config.php"; ?>
<?php
$activelink="categories";
if(isset($_GET['slug'])){
  $slug=$_GET['slug'];
  $data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `products` WHERE `slug`='".$slug."' AND status=1"));
  if(empty($data)){
      redirectFront(base_url);
  }
  $onecatids="";
  if(!empty(unserialize($data['cat_ids']))){
    foreach(unserialize($data['cat_ids']) as $ids){
      $onecatids=$ids;
      $relatedproducts=mysqli_query($conn,"SELECT * FROM `products` WHERE `status`=1 AND cat_ids LIKE '%".'"'.$ids.'"'."%' ORDER BY `name` ASC LIMIT 0,8");
    }
  }
  $categoryrec=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `categories`.`name`, `categories`.`slug` FROM `categories` WHERE `id`='".$onecatids."'"));
}
?>
<?php
if(!empty($data)){
  $meta_title=$data['meta_title'];
  $meta_keyword=$data['meta_keyword'];
  $meta_desc=$data['meta_desc'];
  $canonical=base_url.'product/'.$data['slug'];
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo $data['head_codes']; ?>
<?php include "components/front/front_body.php"; ?>
<?php echo $data['body_codes']; ?>
<?php include "components/front/front_upper_header.php"; ?>

<!-- Breadcrumb Wrapper Start -->
<div class="breadcrumb-section section-bg-2">
    <div class="container-fluid">
    <div class="breadcrumb-wrapper bg-cover" style="background-image: url('<?php echo base_url.'public/static/page-header-bg-1-1.jpg'; ?>');">
            <div class="container">
                <div class="page-heading center">
                    <h6>Wonderpac India</h6>
                    <h1 class="color-white">
                        <?php echo $data['name']; ?>
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product Details Section Start -->
<?php
// Get images
$proimgs_query = mysqli_query($conn,"SELECT * FROM `product_images` WHERE `p_id`='".$data['id']."' ORDER BY `sort` ASC");
$proimgs = [];
while($row = mysqli_fetch_assoc($proimgs_query)){
    $proimgs[] = $row;
}
?>
<section class="product-details-section section-padding section-bg-2">
    <div class="container">
        <div class="product-details-wrapper">
            <div class="row g-5">
                <!-- LEFT SIDE IMAGES -->
                <div class="col-lg-6">
                    <div class="product-image-items">
                        <!-- MAIN IMAGE + EXTRA -->
                        <div class="tab-content">
                            <!-- Main Image -->
                            <div class="tab-pane fade show active" id="img1">
                                <div class="product-image">
                                    <img src="<?php echo base_url.'public/uploads/products/'.$data['display_img']; ?>" alt="">
                                </div>
                            </div>
                            <!-- Extra Images -->
                            <?php $i=2; foreach($proimgs as $img){ ?>
                            <div class="tab-pane fade" id="img<?php echo $i; ?>">
                                <div class="product-image">
                                    <img src="<?php echo base_url.'public/uploads/products/'.$img['filename']; ?>" alt="">
                                </div>
                            </div>
                            <?php $i++; } ?>
                        </div>
                        <!-- THUMBNAILS -->
                        <?php if(count($proimgs) > 0){ ?>
                        <div class="nav nav-tabs mt-3">
                            <!-- Main Thumb -->
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#img1">
                                <img src="<?php echo base_url.'public/uploads/products/'.$data['display_img']; ?>" class="image-tab">
                            </button>
                            <!-- Extra Thumbs -->
                            <?php $i=2; foreach($proimgs as $img){ ?>
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#img<?php echo $i; ?>">
                                <img src="<?php echo base_url.'public/uploads/products/'.$img['filename']; ?>" class="image-tab">
                            </button>
                            <?php $i++; } ?>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <!-- RIGHT SIDE CONTENT -->
                <div class="col-lg-6">
                    <div class="product-details-content">
                        <h3><?php echo $data['name']; ?></h3>
                        <p><?php echo $data['tag_line']; ?></p>
                        <?php if(!empty($data['packing'])){ ?>
                        <h6><b>Packing / Size:</b> <?php echo $data['packing']; ?></h6>
                        <?php } ?>
                        <?php if(!empty($data['type'])){ ?>
                        <h6><b>Type:</b> <?php echo $data['type']; ?></h6>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <!-- DESCRIPTION SECTION -->
            <div class="mt-5">
                <h4>Description</h4>
                <div>
                    <?php echo $data['content']; ?>
                </div>
            </div>

        </div>
    </div>
</section>
<?php include "components/front/front_footer_script.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<?php include "components/front/front_footer.php"; ?>