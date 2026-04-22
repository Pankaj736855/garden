<?php include "../config/config.php"; ?>
<?php include "../modal/admin/categorycatalogmodal.php"; ?>
<?php
$urllink="category";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">

    <div class="page-content">
        <div class="container-fluid">
            
                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <form id="metatagForm">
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
                                                        <a href="<?php echo base_url.'admin/category-catalog'; ?>" class="btn btn-success shadow-none"><i class="mdi mdi-arrow-left-thin align-middle me-1"></i> Back</a>
                                                        <a href="<?php echo base_url.'admin/category-catalog'; ?>" class="btn btn-dark shadow-none">Add More</a>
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
                                                <h4 class="card-title mb-0 flex-grow-1">Manage category catalog page details</h4>
                                                <div class="flex-shrink-0">
                                                    <a href="<?php echo base_url.'export?t='.base64_encode('category_catalog'); ?>" type="button" class="btn btn-soft-info btn-sm shadow-none downloadbcp">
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
                                                                <th scope="col">Category</th>
                                                                <th scope="col">Logo/Favicon</th>
                                                                <th scope="col">Added On</th>
                                                                <th scope="col">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($data as $res){ ?>
                                                                <?php $category=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `categories`.`name` FROM `categories` WHERE `id`='".$res['category_id']."'")); ?>
                                                                <tr>
                                                                    <td></td>
                                                                    <td><?php echo $category['name']; ?></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-shrink-0 me-2">
                                                                                <?php if(!empty($res['logo'])){ ?>
                                                                                    <img src="<?php echo base_url.'public/uploads/category_catalog/'.$res['logo']; ?>" alt="<?php echo $res['logo_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php }else{ ?>
                                                                                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $res['logo_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                                <?php if(!empty($res['favicon'])){ ?>
                                                                                    <img src="<?php echo base_url.'public/uploads/category_catalog/'.$res['favicon']; ?>" alt="<?php echo $res['favicon_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php }else{ ?>
                                                                                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $res['favicon_alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td><?php echo date("d, M Y", strtotime($res['created_at'])); ?></td>
                                                                    <td>
                                                                        <a href="<?php echo base_url.'admin/category-catalog/edit/'.base64_encode($res['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                        <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                        data-delid="<?php echo $res['id']; ?>"
                                                                        data-dellogo="<?php echo $res['logo']; ?>"
                                                                        data-delfavicon="<?php echo $res['favicon']; ?>"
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
                            </form>
                        </div>
                    </div>
                </div>
        </div>
    </div>

<?php include "../components/admin/admin_upper_footer.php"; ?>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>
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
    // --- delete page
    $(document).ready(function() {
        $('.delBtn').click(function(){
            var delid=$(this).attr('data-delid');
            var dellogo=$(this).attr('data-dellogo');
            var delfavicon=$(this).attr('data-delfavicon');
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    delid:delid,
                    dellogo:dellogo,
                    delfavicon:delfavicon,
                    type: 24,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==204){
                            Alert.trash('Data has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete page
</script>

<?php include "../components/admin/admin_footer.php"; ?>