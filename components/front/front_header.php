<?php include "modal/front/commonmodal.php"; ?>
<!DOCTYPE html><html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- ======== Page title ============ -->
    <title><?php echo (isset($meta_title))?$meta_title:'Your Brand'; ?></title>
    <meta name="description" content="<?php echo (isset($meta_desc))?$meta_desc:''; ?>">
    <meta name="keywords" content="<?php echo (isset($meta_keyword))?$meta_keyword:''; ?>">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <!-- favicons Icons -->
    <link rel="icon" href="<?php echo base_url.'favicon.png'; ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url.'favicon-180x180.png'; ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url.'favicon-32x32.png'; ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url.'favicon-16x16.png'; ?>">
    <link rel="manifest" href="<?php echo base_url.'favicon.ico'; ?>">
    <link rel="canonical" href="<?php echo (isset($canonical))?$canonical:''; ?>" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@100;200;300;400;500;600;700;800;900;1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/bootstrap-select.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/animate.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/all.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/jarallax.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/jquery.magnific-popup.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/nouislider.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/nouislider.pips.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/tiny-slider.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/style_1.css">

    <!-- template styles -->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/grdeen.css">
<?php echo $settings['head_codes']; ?>


