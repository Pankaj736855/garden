<?php include "../config/config.php"; ?>
<?php include "../modal/admin/metatagsmodal.php"; ?>
<?php
$urllink="meta_tags";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>

    <div class="page-content">
        <div class="container-fluid">
            
                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <form id="sitemapForm">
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
                                                        <a href="<?php echo base_url.'admin/meta-tags'; ?>" class="btn btn-success shadow-none"><i class="mdi mdi-arrow-left-thin align-middle me-1"></i> Back</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="card">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">Add sitemap file</h4>
                                            </div><!-- end card header -->
                                            <div class="card-body">
                                                <div class="row gy-2">
                                                    <div class="col-xxl-12 col-md-12">
                                                    <label for="slug" class="form-label">Sitemap File</label>
                                                        <div class="input-group mb-3">
                                                            <input type="file" name="sitemap" id="sitemap" class="form-control">
                                                        </div>
                                                        <?php if(file_exists("../sitemap.xml")){ ?>
                                                            <p><a href="<?php echo base_url.'sitemap.xml'; ?>" target="_blank"><span class="mdi mdi-sitemap-outline" style="font-size: 18px;"></span> Sitemap.xml</a></p>
                                                            <p class="delBtn" style="cursor: pointer;width: fit-content;"><span class="mdi mdi-trash-can-outline" style="font-size: 16px;"></span>Delete Sitemap</p>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-xxl-12 col-md-12">
                                                        <input type="hidden" name="type" value="12">
                                                        <button class="btn btn-dark waves-effect waves-light subbtn" type="submit">Submit</button>
                                                        <button class="btn btn-dark waves-effect waves-light waitbtn" type="button" style="display: none;">Please wait..</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        </div>
    </div>

<?php include "../components/admin/admin_upper_footer.php"; ?>

<script>
    //----- Page Form Submit js Code
    $(document).ready(function() {
        $('#sitemapForm').submit(function(event){
            event.preventDefault();
            if(sitemapForm.sitemap.value==""){
                sitemapForm.sitemap.focus();
            }else{
                $('.waitbtn').show();
                $('.subbtn').hide();
                var formData = new FormData(this);
                $.ajax({
                    type:'POST',
                    url: url+'controller/admincontroller.php',
                    data:formData,
                    cache:false,contentType: false,processData: false,
                    success:function(data){
                        $('.waitbtn').hide();
                        $('.subbtn').show();
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==223){
                            Alert.success('Sitemap successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                window.location.href=url+"admin/sitemap";
                            }, 1500);
                        }
                    }
                });
            }
        });
    });
</script>

<script>
    // --- delete page
    $(document).ready(function() {
        $('.delBtn').click(function(){
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    type: 13,
                },
                success: function(data){
                    var dataResult = JSON.parse(data);
                    if(dataResult.Code==224){
                        Alert.trash('Sitemap has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        location.reload();
                    }
                }
                });
            }
        });
    });
    // --- end delete page
</script>

<?php include "../components/admin/admin_footer.php"; ?>