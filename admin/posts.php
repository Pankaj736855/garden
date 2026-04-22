<?php include "../config/config.php"; ?>
<?php include "../modal/admin/postsmodal.php"; ?>
<?php
$pagelink="post";
$urllink="posts";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<style>
    #myTable {
        color: #000;
    }
    </style>
<?php include "../components/admin/admin_header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

                    <div class="h-100">
                        <div class="row mb-3 pb-1">
                            <div class="col-12">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-16 mb-1">Welcome, <?php echo $_SESSION['adminauth']['name']; ?></h4>
                                        <p class="text-muted mb-0">Here's you manage your website</p>
                                    </div>
                                    <div class="mt-3 mt-lg-0">
                                        <div class="row g-3 mb-0 align-items-center">
                                            <div class="col-sm-auto">
                                                <div class="input-group">
                                                    <input type="text" class="form-control border-0 dash-filter-picker shadow" value="<?php echo date('d-M-Y'); ?>">
                                                    <div class="input-group-text bg-primary border-primary text-white">
                                                        <i class="ri-calendar-2-line"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <a href="<?php echo base_url.'admin/dashboard'; ?>" class="btn btn-success shadow-none"><i class="mdi mdi-arrow-left-thin align-middle me-1"></i> Back</a>
                                                <a href="<?php echo base_url.'admin/post'; ?>" class="btn btn-dark waves-effect waves-light subbtn" type="submit">Add new post </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header align-items-center d-flex">
                                        <div class="flex-shrink-0">
                                            <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link active" data-bs-toggle="tab" href="#today" role="tab" aria-selected="true">
                                                        All
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#weekly" role="tab" aria-selected="false" tabindex="-1">
                                                        Published
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#monthly" role="tab" aria-selected="false" tabindex="-1">
                                                        Scheduled
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content text-muted">
                                            <div class="tab-pane active" id="today" role="tabpanel">
                                                <div class="table-responsive table-card">
                                                    <table id="myTable" class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Image</th>
                                                                <th scope="col">Title</th>
                                                                <th scope="col">Assign Category</th>
                                                                <th scope="col">Type</th>
                                                                <th scope="col">Packing</th>
                                                                <th scope="col">Status</th>
                                                                <th scope="col">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($posts as $post){ ?>
                                                                <tr>
                                                                    <td></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-shrink-0 me-2">
                                                                                <?php if(!empty($post['image'])){ ?>
                                                                                <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/post/'.$post['image']; ?>">
                                                                                <img src="<?php echo base_url.'public/uploads/post/'.$post['image']; ?>" alt="<?php echo $post['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                </a>
                                                                                <?php }else{ ?>
                                                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $post['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                                <?php if(!empty($post['bc_img'])){ ?>
                                                                                <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/post/'.$post['bc_img']; ?>">
                                                                                <img src="<?php echo base_url.'public/uploads/post/'.$post['bc_img']; ?>" alt="<?php echo $post['bc_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                </a>
                                                                                <?php }else{ ?>
                                                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $post['bc_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td><?php echo $post['name']; ?></td>
                                                                    <td>
                                                                        <?php
                                                                            $arr_cat_ids=unserialize($post['cat_ids']);
                                                                            if(!empty($arr_cat_ids)){
                                                                                foreach($arr_cat_ids as $cat_id){
                                                                                    $parentCategories = getParentCategories($conn, $cat_id);
                                                                                    $categorynames = [];
                                                                                    $separator = '<span class="mdi mdi-arrow-right-bold"></span>';
                                                                                    foreach($parentCategories as $categoryname){
                                                                                        $categorynames[] = $categoryname['name'];
                                                                                        echo "<p class='mb-0'></p>";
                                                                                    }
                                                                                    $result = implode($separator, $categorynames);
                                                                                    echo $result;
                                                                                }
                                                                            }else{
                                                                                echo "<span class='text-muted'>Uncategorized</span>";
                                                                            }
                                                                        ?>
                                                                    </td>
                                                                    <td><?php
                                                                        if(!empty($post['date'])){
                                                                            echo $post['author'];
                                                                        }else{
                                                                            echo "<small class='text-muted'>No Author</small>";
                                                                        }
                                                                        ?></td>
                                                                    <td>
                                                                        <?php
                                                                        if(!empty($post['date'])){
                                                                            echo date("d, M Y", strtotime($post['date']));
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                        <div class='form-check form-switch'>
                                                                        <?php if($post['status']==1){ ?>
                                                                            <input class='form-check-input statusbtn' value='<?php echo $post['id']; ?>' data-tablename='post' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                        <?php }else{ ?>
                                                                            <input class='form-check-input statusbtn' value='<?php echo $post['id']; ?>' data-tablename='post' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                        <?php } ?>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <a href="<?php echo base_url.'admin/post/edit/'.base64_encode($post['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                        <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                        data-delid="<?php echo $post['id']; ?>" 
                                                                        data-deldisplayimg="<?php echo $post['image']; ?>"
                                                                        data-delbcimg="<?php echo $post['bc_img']; ?>"
                                                                        ><i class="mdi mdi-trash-can-outline"></i></a>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="weekly" role="tabpanel">
                                                <div class="table-responsive table-card">
                                                    <table id="myTable" class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Image</th>
                                                                <th scope="col">Title</th>
                                                                <th scope="col">Assign Category</th>
                                                                <th scope="col">Type</th>
                                                                <th scope="col">Packing</th>
                                                                <th scope="col">Status</th>
                                                                <th scope="col">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($publishposts as $publishpost){ ?>
                                                                <tr>
                                                                    <td></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-shrink-0 me-2">
                                                                                <?php if(!empty($publishpost['image'])){ ?>
                                                                                <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/post/'.$publishpost['image']; ?>">
                                                                                <img src="<?php echo base_url.'public/uploads/post/'.$publishpost['image']; ?>" alt="<?php echo $publishpost['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                </a>
                                                                                <?php }else{ ?>
                                                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $publishpost['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                                <?php if(!empty($publishpost['bc_img'])){ ?>
                                                                                <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/post/'.$publishpost['bc_img']; ?>">
                                                                                <img src="<?php echo base_url.'public/uploads/post/'.$publishpost['bc_img']; ?>" alt="<?php echo $publishpost['bc_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                </a>
                                                                                <?php }else{ ?>
                                                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $publishpost['bc_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td><?php echo $publishpost['name']; ?></td>
                                                                    <td>
                                                                        <?php
                                                                            $arr_cat_ids=unserialize($publishpost['cat_ids']);
                                                                            if(!empty($arr_cat_ids)){
                                                                                foreach($arr_cat_ids as $cat_id){
                                                                                    $parentCategories = getParentCategories($conn, $cat_id);
                                                                                    $categorynames = [];
                                                                                    $separator = '<span class="mdi mdi-arrow-right-bold"></span>';
                                                                                    foreach($parentCategories as $categoryname){
                                                                                        $categorynames[] = $categoryname['name'];
                                                                                        echo "<p class='mb-0'></p>";
                                                                                    }
                                                                                    $result = implode($separator, $categorynames);
                                                                                    echo $result;
                                                                                }
                                                                            }else{
                                                                                echo "<span class='text-muted'>Uncategorized</span>";
                                                                            }
                                                                        ?>
                                                                    </td>
                                                                    <td><?php
                                                                        if(!empty($publishpost['date'])){
                                                                            echo $publishpost['author'];
                                                                        }else{
                                                                            echo "<small class='text-muted'>No Author</small>";
                                                                        }
                                                                        ?></td>
                                                                    <td>
                                                                        <?php
                                                                        if(!empty($publishpost['date'])){
                                                                            echo date("d, M Y", strtotime($publishpost['date']));
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                        <div class='form-check form-switch'>
                                                                        <?php if($publishpost['status']==1){ ?>
                                                                            <input class='form-check-input statusbtn' value='<?php echo $publishpost['id']; ?>' data-tablename='post' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                        <?php }else{ ?>
                                                                            <input class='form-check-input statusbtn' value='<?php echo $publishpost['id']; ?>' data-tablename='post' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                        <?php } ?>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <a href="<?php echo base_url.'admin/post/edit/'.base64_encode($publishpost['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                        <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                        data-delid="<?php echo $publishpost['id']; ?>" 
                                                                        data-deldisplayimg="<?php echo $publishpost['image']; ?>"
                                                                        data-delbcimg="<?php echo $publishpost['bc_img']; ?>"
                                                                        ><i class="mdi mdi-trash-can-outline"></i></a>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="monthly" role="tabpanel">
                                                <div class="table-responsive table-card">
                                                    <table id="myTable" class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">S.No</th>
                                                                <th scope="col">Image</th>
                                                                <th scope="col">Title</th>
                                                                <th scope="col">Assign Category</th>
                                                                <th scope="col">Type</th>
                                                                <th scope="col">Packing</th>
                                                                <th scope="col">Status</th>
                                                                <th scope="col">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($scheduledposts as $scheduledpost){ ?>
                                                                <tr>
                                                                    <td></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-shrink-0 me-2">
                                                                                <?php if(!empty($scheduledpost['image'])){ ?>
                                                                                <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/post/'.$scheduledpost['image']; ?>">
                                                                                <img src="<?php echo base_url.'public/uploads/post/'.$scheduledpost['image']; ?>" alt="<?php echo $scheduledpost['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                </a>
                                                                                <?php }else{ ?>
                                                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $scheduledpost['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                                <?php if(!empty($scheduledpost['bc_img'])){ ?>
                                                                                <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/post/'.$scheduledpost['bc_img']; ?>">
                                                                                <img src="<?php echo base_url.'public/uploads/post/'.$scheduledpost['bc_img']; ?>" alt="<?php echo $scheduledpost['bc_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                </a>
                                                                                <?php }else{ ?>
                                                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $scheduledpost['bc_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td><?php echo $scheduledpost['name']; ?></td>
                                                                    <td>
                                                                        <?php
                                                                            $arr_cat_ids=unserialize($scheduledpost['cat_ids']);
                                                                            if(!empty($arr_cat_ids)){
                                                                                foreach($arr_cat_ids as $cat_id){
                                                                                    $parentCategories = getParentCategories($conn, $cat_id);
                                                                                    $categorynames = [];
                                                                                    $separator = '<span class="mdi mdi-arrow-right-bold"></span>';
                                                                                    foreach($parentCategories as $categoryname){
                                                                                        $categorynames[] = $categoryname['name'];
                                                                                        echo "<p class='mb-0'></p>";
                                                                                    }
                                                                                    $result = implode($separator, $categorynames);
                                                                                    echo $result;
                                                                                }
                                                                            }else{
                                                                                echo "<span class='text-muted'>Uncategorized</span>";
                                                                            }
                                                                        ?>
                                                                    </td>
                                                                    <td><?php
                                                                        if(!empty($scheduledpost['date'])){
                                                                            echo $scheduledpost['author'];
                                                                        }else{
                                                                            echo "<small class='text-muted'>No Author</small>";
                                                                        }
                                                                        ?></td>
                                                                    <td>
                                                                        <?php
                                                                        if(!empty($scheduledpost['date'])){
                                                                            echo date("d, M Y", strtotime($scheduledpost['date']));
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                        <div class='form-check form-switch'>
                                                                        <?php if($scheduledpost['status']==1){ ?>
                                                                            <input class='form-check-input statusbtn' value='<?php echo $scheduledpost['id']; ?>' data-tablename='post' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                        <?php }else{ ?>
                                                                            <input class='form-check-input statusbtn' value='<?php echo $scheduledpost['id']; ?>' data-tablename='post' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                        <?php } ?>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <a href="<?php echo base_url.'admin/post/edit/'.base64_encode($scheduledpost['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                        <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                        data-delid="<?php echo $scheduledpost['id']; ?>" 
                                                                        data-deldisplayimg="<?php echo $scheduledpost['image']; ?>"
                                                                        data-delbcimg="<?php echo $scheduledpost['bc_img']; ?>"
                                                                        ><i class="mdi mdi-trash-can-outline"></i></a>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include "../components/admin/admin_upper_footer.php"; ?>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>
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

<script>
    $(document).ready( function () {
        $('#myTable').DataTable({
            "pageLength": 25,
            "columnDefs": [
                {
                "targets": 0,
                "orderable": false,
                "searchable": false,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
                }
            ]
        });
    });
</script>

<script>
    // --- delete post
    $(document).ready(function() {
        $('.delBtn').click(function(){
            var delId=$(this).attr('data-delId');
            var deldisplayimg=$(this).attr('data-deldisplayimg');
            var delbcimg=$(this).attr('data-delbcimg');
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    delId:delId,
                    deldisplayimg:deldisplayimg,
                    delbcimg:delbcimg,
                    type: 18,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==232){
                            Alert.trash('Post has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete post
</script>
<?php include "../components/admin/admin_footer.php"; ?>