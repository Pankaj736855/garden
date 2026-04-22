<?php include "../config/config.php"; ?>
<?php include "../modal/admin/productsmodal.php"; ?>
<?php
$pagelink="product";
$urllink="products";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
<style>
.title-item {
	white-space: normal !important;
}
</style>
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
                                                <a href="<?php echo base_url.'admin/product'; ?>" class="btn btn-dark waves-effect waves-light subbtn" type="submit">Add new product</a>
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
                                        <h4 class="card-title mb-0 flex-grow-1">Manage product</h4>
                                        <div class="flex-shrink-0">
                                            <a href="<?php echo base_url.'export?t='.base64_encode('products'); ?>" type="button" class="btn btn-soft-info btn-sm shadow-none downloadbcp">
                                                <i class="mdi mdi-cloud-download"></i> Download CSV Backup
                                            </a>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table id="myTable" class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                                <thead class="text-muted table-light">
                                                    <tr>
                                                        <th scope="col">S.No</th>
                                                        <th scope="col">Image</th>
                                                        <th scope="col">Images</th>
                                                        <th scope="col">Name</th>
                                                        <th scope="col">Assign Category</th>
                                                        <th scope="col">Type</th>
                                                        <th scope="col">Packing</th>
                                                        <th scope="col">Added on</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($products as $product){ ?>
                                                        <tr>
                                                            <td><?php echo $product['seriesnum']; ?></td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-2">
                                                                        <?php if(!empty($product['display_img'])){ ?>
                                                                        <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/products/'.$product['display_img']; ?>">
                                                                        <img src="<?php echo base_url.'public/uploads/products/'.$product['display_img']; ?>" alt="<?php echo $product['display_img_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                        </a>
                                                                        <?php }else{ ?>
                                                                        <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $product['display_img_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                        <?php } ?>
                                                                        <?php if(!empty($product['back_img'])){ ?>
                                                                        <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/products/'.$product['back_img']; ?>">
                                                                        <img src="<?php echo base_url.'public/uploads/products/'.$product['back_img']; ?>" alt="<?php echo $product['back_img_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                        </a>
                                                                        <?php }else{ ?>
                                                                        <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $product['back_img_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                        <?php } ?>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="images-container">
                                                                    <?php
                                                                    $imagesdata=mysqli_query($conn,"SELECT * FROM `product_images` WHERE `p_id`='".$product['id']."' ORDER BY `sort` ASC");
                                                                    foreach($imagesdata as $img){
                                                                    ?>
                                                                    <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/products/'.$img['filename']; ?>">
                                                                        <img src="<?php echo base_url.'public/uploads/products/'.$img['filename']; ?>" alt="<?php echo $product['display_img_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                    </a>
                                                                    <?php } ?>
                                                                </div>
                                                            </td>
                                                            <td class="title-item">
                                                                <?php echo $product['name']; ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                    $arr_cat_ids=unserialize($product['cat_ids']);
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
                                                            <td><?php echo $product['type']; ?></td>
                                                            <td><?php echo $product['packing']; ?></td>
                                                            <td><?php echo date('d M, y', strtotime($product['created_at'])); ?></td>
                                                            <td>
                                                                <div class='form-check form-switch'>
                                                                <?php if($product['status']==1){ ?>
                                                                    <input class='form-check-input statusbtn' value='<?php echo $product['id']; ?>' data-tablename='products' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                <?php }else{ ?>
                                                                    <input class='form-check-input statusbtn' value='<?php echo $product['id']; ?>' data-tablename='products' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                <?php } ?>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <a href="<?php echo base_url.'admin/product/edit/'.base64_encode($product['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                data-delid="<?php echo $product['id']; ?>" 
                                                                data-deldisplayimg="<?php echo $product['display_img']; ?>"
                                                                data-delback_img="<?php echo $product['back_img']; ?>"
                                                                ><i class="mdi mdi-trash-can-outline"></i></a>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div> <!-- .card-->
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
                // "render": function (data, type, row, meta) {
                //     return meta.row + 1;
                // }
                }
            ]
        });
    });
</script>

<script>
    // --- delete product
    $(document).ready(function() {
        $(document).on('click','.delBtn',function(){
            var delId=$(this).attr('data-delId');
            var deldisplayimg=$(this).attr('data-deldisplayimg');
            var delback_img=$(this).attr('data-delback_img');
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    delId:delId,
                    deldisplayimg:deldisplayimg,
                    delback_img:delback_img,
                    type: 5,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==214){
                            Alert.trash('Product has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete product
</script>
<?php include "../components/admin/admin_footer.php"; ?>