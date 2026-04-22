<?php include "../config/config.php"; ?>
<?php include "../modal/admin/settingsmodal.php"; ?>
<?php
$urllink="settings";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>

    <div class="page-content">
        <div class="container-fluid">
            <form id="settingsForm">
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
                                                    <input type="hidden" name="e_logo" value="<?php echo (isset($rec_edit['logo']))?$rec_edit['logo']:''; ?>">
                                                    <input type="hidden" name="e_logo2" value="<?php echo (isset($rec_edit['logo2']))?$rec_edit['logo2']:''; ?>">
                                                    <input type="hidden" name="e_favicon" value="<?php echo (isset($rec_edit['favicon']))?$rec_edit['favicon']:''; ?>">
                                                    <input type="hidden" name="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                    <input type="hidden" name="type" value="9">
                                                    <button class="btn btn-dark waves-effect waves-light subbtn" type="submit">Save</button>
                                                    <button class="btn btn-dark waves-effect waves-light waitbtn" type="button" style="display: none;">Please wait..</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Add Contact Details</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-2">
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="mobiles" class="form-label">Mobile Numbers <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Hint : Multiple mobile number Saperated by comma(,)"></span></label>
                                                        <input type="text" class="form-control" name="mobiles" id="mobiles" value="<?php echo (isset($rec_edit['mobiles']))?unserialize($rec_edit['mobiles']):''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="emails" class="form-label">Emails <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Hint : Multiple email Saperated by comma(,)"></span></label>
                                                    <div class="input-group">
                                                        <input type="text" name="emails" id="emails" value="<?php echo (isset($rec_edit['emails']))?unserialize($rec_edit['emails']):''; ?>" class="form-control" placeholder="">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="address" class="form-label">Address</label>
                                                    <div class="input-group">
                                                        <input type="text" name="address" id="address" value="<?php echo (isset($rec_edit['address']))?$rec_edit['address']:''; ?>" class="form-control" placeholder="">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="office_time" class="form-label">Office Time</label>
                                                    <div class="input-group">
                                                    <textarea class="form-control" name="office_time" id="office_time" placeholder=""><?php echo (isset($rec_edit['office_time']))?$rec_edit['office_time']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="iframe_link" class="form-label">iframe Link</label>
                                                    <div class="input-group">
                                                        <input type="text" name="iframe_link" id="iframe_link" value="<?php echo (isset($rec_edit['iframe_link']))?$rec_edit['iframe_link']:''; ?>" class="form-control" placeholder="">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="map_link" class="form-label">Map Link</label>
                                                    <div class="input-group">
                                                        <input type="text" name="map_link" id="map_link" value="<?php echo (isset($rec_edit['map_link']))?$rec_edit['map_link']:''; ?>" class="form-control" placeholder="">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="logo" class="form-label">Logo</label>
                                                        <input type="file" class="form-control" name="logo" id="logo" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['logo'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/settings/'.$rec_edit['logo']; ?>" id="showimage" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="settings" 
                                                            data-folder="settings" 
                                                            data-delfield="logo" 
                                                            data-delimg="<?php echo $rec_edit['logo']; ?>" 
                                                            data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                        <?php }else{ ?>
                                                            <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                        <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="logo_alt" class="form-label">Logo Alt</label>
                                                        <input type="text" class="form-control" name="logo_alt" id="logo_alt" value="<?php echo (isset($rec_edit['logo_alt']))?$rec_edit['logo_alt']:''; ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="logo2" class="form-label">Black / White Logo</label>
                                                        <input type="file" class="form-control" name="logo2" id="logo2" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['logo2'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/settings/'.$rec_edit['logo2']; ?>" id="showimage" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="settings" 
                                                            data-folder="settings" 
                                                            data-delfield="logo2" 
                                                            data-delimg="<?php echo $rec_edit['logo2']; ?>" 
                                                            data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                        <?php }else{ ?>
                                                            <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                        <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="logo2_alt" class="form-label">Black / White Logo Alt</label>
                                                        <input type="text" class="form-control" name="logo2_alt" id="logo2_alt" value="<?php echo (isset($rec_edit['logo2_alt']))?$rec_edit['logo2_alt']:''; ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="favicon" class="form-label">Favicon</label>
                                                        <input type="file" class="form-control" name="favicon" id="favicon" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['favicon'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/settings/'.$rec_edit['favicon']; ?>" id="showimage2" class="img-thumbnail mt-1" width="40px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="settings" 
                                                            data-folder="settings" 
                                                            data-delfield="favicon" 
                                                            data-delimg="<?php echo $rec_edit['favicon']; ?>" 
                                                            data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                        <?php }else{ ?>
                                                            <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage2" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                        <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="favicon_alt" class="form-label">Favicon Alt</label>
                                                        <input type="text" class="form-control" name="favicon_alt" id="favicon_alt" value="<?php echo (isset($rec_edit['favicon_alt']))?$rec_edit['favicon_alt']:''; ?>" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Social Link</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-2">
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="facebook" class="form-label">Facebook</label>
                                                        <input type="text" class="form-control" name="facebook" id="facebook" value="<?php echo (isset($rec_edit['facebook']))?$rec_edit['facebook']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="instagram" class="form-label">Instagram</label>
                                                        <input type="text" class="form-control" name="instagram" id="instagram" value="<?php echo (isset($rec_edit['instagram']))?$rec_edit['instagram']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="twitter" class="form-label">Twitter</label>
                                                        <input type="text" class="form-control" name="twitter" id="twitter" value="<?php echo (isset($rec_edit['twitter']))?$rec_edit['twitter']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="youtube" class="form-label">Youtube</label>
                                                        <input type="text" class="form-control" name="youtube" id="youtube" value="<?php echo (isset($rec_edit['youtube']))?$rec_edit['youtube']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="linkedin" class="form-label">Linkedin</label>
                                                        <input type="text" class="form-control" name="linkedin" id="linkedin" value="<?php echo (isset($rec_edit['linkedin']))?$rec_edit['linkedin']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="pinterest" class="form-label">Pinterest</label>
                                                        <input type="text" class="form-control" name="pinterest" id="pinterest" value="<?php echo (isset($rec_edit['pinterest']))?$rec_edit['pinterest']:''; ?>" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Mail Setup</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row gy-2">
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="to_mail" class="form-label">To Mail:</label>
                                                        <input type="email" class="form-control" name="to_mail" id="to_mail" value="<?php echo (isset($rec_edit['to_mail']))?$rec_edit['to_mail']:''; ?>" placeholder="example@gmail.com" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="fromname" class="form-label">From:</label>
                                                        <input type="text" class="form-control" name="fromname" id="fromname" value="<?php echo (isset($rec_edit['fromname']))?$rec_edit['fromname']:''; ?>" placeholder="Your Brand" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="cc_mail" class="form-label">CC Mail <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Hint : Multiple email Saperated by comma(,)"></span></label>
                                                        <textarea class="form-control" name="cc_mail" id="cc_mail" placeholder="example@gmail.com,example@gmail.com"><?php echo (isset($rec_edit['cc_mail']))?unserialize($rec_edit['cc_mail']):''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="bcc_mail" class="form-label">Bcc Mail <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Hint : Multiple email Saperated by comma(,)"></span></label>
                                                        <textarea class="form-control" name="bcc_mail" id="bcc_mail" placeholder="example@gmail.com,example@gmail.com"><?php echo (isset($rec_edit['bcc_mail']))?unserialize($rec_edit['bcc_mail']):''; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Codes</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-4">
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="head_codes" class="form-label">Head Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Add head codes for all pages here"></span></label>
                                                        <textarea class="form-control" rows="5" name="head_codes" id="head_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['head_codes']))?$rec_edit['head_codes']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                    <div>
                                                        <label for="body_codes" class="form-label">Body Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Add body codes for all pages here"></span></label>
                                                        <textarea class="form-control" rows="5" name="body_codes" id="body_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['body_codes']))?$rec_edit['body_codes']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                    <div>
                                                        <label for="copyright" class="form-label">Copyright <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Add your copyright here"></span></label>
                                                        <textarea class="form-control" rows="3" name="copyright" id="copyright" placeholder="Type here </>"><?php echo (isset($rec_edit['copyright']))?$rec_edit['copyright']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="footer_tag_line" class="form-label">Footer Tag Line</label>
                                                    <div class="input-group">
                                                    <textarea class="form-control" name="footer_tag_line" id="footer_tag_line" placeholder=""><?php echo (isset($rec_edit['footer_tag_line']))?$rec_edit['footer_tag_line']:''; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

<?php include "../components/admin/admin_upper_footer.php"; ?>
<script>
    logo.onchange = evt => {
        $('#showimage').show();
    const [file] = logo.files
    if (file) {
        showimage.src = URL.createObjectURL(file)
    }
    }
    favicon.onchange = evt => {
        $('#showimage2').show();
    const [file] = favicon.files
    if (file) {
        showimage2.src = URL.createObjectURL(file)
    }
    }
</script>

<script>
    //----- Category Form Submit js Code
    $(document).ready(function() {
        $('#settingsForm').submit(function(event){
            event.preventDefault();
            if(settingsForm.name.value==""){
                settingsForm.name.focus();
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
                        if(dataResult.Code==218){
                            Alert.success('Settings successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                location.reload();
                            }, 1500);
                        }else if(dataResult.Code==219){
                            Alert.warning('Logo size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==220){
                            Alert.warning('Favicon size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
</script>

<script>
    // --- delete image
    $(document).ready(function() {
        $('.imgdel').click(function(){
            var delid=$(this).attr('data-delid');
            var delimg=$(this).attr('data-delimg');
            var delfield=$(this).attr('data-delfield');
            var tablename=$(this).attr('data-tablename');
            var folder=$(this).attr('data-folder');
            if(confirm("You won't be able to revert this!")){
                $(this).parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    delid:delid,
                    delimg:delimg,
                    delfield:delfield,
                    tablename:tablename,
                    folder:folder,
                    type: 7,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==216){
                            Alert.trash('Image has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete image
</script>
<?php include "../components/admin/admin_footer.php"; ?>