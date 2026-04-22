</head>
<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

    <header id="page-topbar">
        <div class="layout-width">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box horizontal-logo">
                        <a href="<?php echo base_url.'admin/dashboard'; ?>" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-sm.png" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-dark.png" alt="" height="17">
                            </span>
                        </a>

                        <a href="<?php echo base_url.'admin/dashboard'; ?>" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-sm.png" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-light.png" alt="" height="17">
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none" id="topnav-hamburger-icon">
                        <span class="hamburger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>

                <div class="d-flex align-items-center">

                    <div class="dropdown d-md-none topbar-head-dropdown header-item">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-search fs-22"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-search-dropdown">
                            <form class="p-3">
                                <div class="form-group m-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dropdown topbar-head-dropdown ms-1 header-item">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-category-alt fs-22"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg p-0 dropdown-menu-end">
                            <div class="p-3 border-top-0 border-start-0 border-end-0 border-dashed border">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0 fw-semibold fs-15"> Web Apps </h6>
                                    </div>
                                </div>
                            </div>

                            <div class="p-2">
                                <div class="row g-0">
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="<?php echo base_url; ?>" target="blank">
                                            <i class="mdi mdi-search-web"></i>
                                            <span>Website</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

           

                    <div class="ms-1 header-item d-none d-sm-flex">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" data-toggle="fullscreen">
                            <i class="bx bx-fullscreen fs-22"></i>
                        </button>
                    </div>

                    <div class="ms-1 header-item d-none d-sm-flex">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode shadow-none">
                            <i class="bx bx-moon fs-22"></i>
                        </button>
                    </div>

                    <div class="dropdown ms-sm-3 header-item topbar-user">
                        <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-flex align-items-center">
                                <img class="rounded-circle header-profile-user" src="<?php echo base_url.'public/admin_assets/' ?>images/avatar-1.jpg" alt="Header Avatar">
                                <span class="text-start ms-xl-2">
                                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"><?php echo $_SESSION['adminauth']['name']; ?></span>
                                    <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Founder</span>
                                </span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <h6 class="dropdown-header">Welcome <?php echo $_SESSION['adminauth']['name']; ?>!</h6>
                            <a class="dropdown-item" href="#"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a>
                            <a class="dropdown-item" href="<?php echo base_url.'admin/logout';  ?>"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- removeNotificationModal -->
    <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you sure ?</h4>
                            <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                    </div>
                </div>

            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    
    <!-- ========== App Menu ========== -->
    <div class="app-menu navbar-menu">
        <!-- LOGO -->
        <div class="navbar-brand-box">
            <!-- Dark Logo-->
            <a href="<?php echo base_url.'admin/dashboard'; ?>" class="logo logo-dark">
                <span class="logo-sm">
                    <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-sm.png" alt="" height="22">
                </span>
                <span class="logo-lg">
                    <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-dark.png" alt="" height="40">
                </span>
            </a>
            <!-- Light Logo-->
            <a href="<?php echo base_url.'admin/dashboard'; ?>" class="logo logo-light">
                <span class="logo-sm">
                    <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-sm.png" alt="" height="17">
                </span>
                <span class="logo-lg">
                    <img src="<?php echo base_url.'public/admin_assets/' ?>images/logo-light.png" alt="" height="40">
                </span>
            </a>
            <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                <i class="ri-record-circle-line"></i>
            </button>
        </div>

        <div id="scrollbar">
            <div class="container-fluid">

                <div id="two-column-menu">
                </div>
                <ul class="navbar-nav" id="navbar-nav">
                    <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='dashboard')?'active':''; ?>" href="<?php echo base_url.'admin/dashboard'; ?>">
                        <i class="mdi mdi-speedometer"></i> <span data-key="t-widgets">Dashboards</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='category')?'active':''; ?>" href="<?php echo base_url.'admin/category'; ?>">
                        <i class="mdi mdi-view-grid-plus-outline"></i> <span data-key="t-widgets">Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($pagelink)&&$pagelink=='product')?'active':''; ?>" href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarApps">
                        <i class="ri-stack-line"></i> <span data-key="t-apps">Products</span>
                        </a>
                        <div class="collapse menu-dropdown <?php echo (isset($pagelink)&&$pagelink=='product')?'show':''; ?>" id="sidebarApps">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="<?php echo base_url.'admin/product'; ?>" class="nav-link <?php echo (isset($urllink)&&$urllink=='product')?'active':''; ?>" data-key="t-chat"> Add Product </a>
                                    <a href="<?php echo base_url.'admin/manage/product'; ?>" class="nav-link <?php echo (isset($urllink)&&$urllink=='products')?'active':''; ?>" data-key="t-chat"> Manage Product </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($pagelink)&&$pagelink=='post')?'active':''; ?>" href="#sidebarblogApps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarblogApps">
                        <i class="mdi mdi-bitcoin"></i> <span data-key="t-post">Post</span>
                        </a>
                        <div class="collapse menu-dropdown <?php echo (isset($pagelink)&&$pagelink=='post')?'show':''; ?>" id="sidebarblogApps">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="<?php echo base_url.'admin/post'; ?>" class="nav-link <?php echo (isset($urllink)&&$urllink=='post')?'active':''; ?>" data-key="t-chat"> Add Post </a>
                                    <a href="<?php echo base_url.'admin/manage/post'; ?>" class="nav-link <?php echo (isset($urllink)&&$urllink=='posts')?'active':''; ?>" data-key="t-chat"> Manage Post </a>
                                    <a href="<?php echo base_url.'admin/post/category'; ?>" class="nav-link <?php echo (isset($urllink)&&$urllink=='post_category')?'active':''; ?>" data-key="t-chat"> Post Category </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='testimonial')?'active':''; ?>" href="<?php echo base_url.'admin/testimonial'; ?>">
                        <i class="mdi mdi-human-male-female"></i> <span data-key="t-widgets">Testimonial</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='all_purpose')?'active':''; ?>" href="<?php echo base_url.'admin/all-purpose'; ?>">
                        <i class="mdi mdi-book-plus-multiple"></i> <span data-key="t-widgets">All Purpose</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='banner')?'active':''; ?>" href="<?php echo base_url.'admin/banner'; ?>">
                        <i class="mdi mdi-folder-image"></i> <span data-key="t-widgets">Banners</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='meta_tags')?'active':''; ?>" href="<?php echo base_url.'admin/meta-tags'; ?>">
                        <i class="mdi mdi-tag-outline"></i> <span data-key="t-widgets">Meta Tags</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='page')?'active':''; ?>" href="<?php echo base_url.'admin/page'; ?>">
                        <i class="mdi mdi-book-open-page-variant"></i> <span data-key="t-widgets">Pages</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php echo (isset($urllink)&&$urllink=='settings')?'active':''; ?>" href="<?php echo base_url.'admin/settings'; ?>">
                        <i class="mdi mdi-cog-outline"></i> <span data-key="t-widgets">Settings</span>
                        </a>
                    </li>

                </ul>
            </div>
            <!-- Sidebar -->
        </div>

        <div class="sidebar-background"></div>
    </div>
    <!-- Left Sidebar End -->
    <!-- Vertical Overlay-->
    <div class="vertical-overlay"></div>
    
    <!-- Start right Content here -->
    <div class="main-content">