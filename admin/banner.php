<?php include "../config/config.php"; ?>
<?php include "../modal/admin/bannermodal.php"; ?>
<?php
$urllink="banner";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">

    <div class="page-content">
        <div class="container-fluid">
            <form id="bannerForm">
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
                                                    <input type="hidden" name="e_img" value="<?php echo (isset($rec_edit['image']))?$rec_edit['image']:''; ?>">
                                                    <input type="hidden" name="e_id" id="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                    <input type="hidden" name="type" value="21">
                                                    <button class="btn btn-dark waves-effect waves-light subbtn" type="submit">Submit</button>
                                                    <button class="btn btn-dark waves-effect waves-light waitbtn" type="button" style="display: none;">Please wait..</button>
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
                                            <h4 class="card-title mb-0 flex-grow-1">Add New Banners</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-4">
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="alt" class="form-label">Assign Category <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Alt Text is a brief text description of an image."></span></label>
                                                        <select class="form-control" name="category_id" id="category_id">
                                                            <option value=""></option>
                                                            <?php foreach($parentcategories as $parentcategory){ ?>
                                                            <option value="<?php echo $parentcategory['id']; ?>" <?php echo (isset($rec_edit)&&$rec_edit['category_id']==$parentcategory['id'])?'selected':''; ?> > <?php echo $parentcategory['name']; ?> </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="image" class="form-label">Banner</label>
                                                        <input type="file" class="form-control" name="image" id="image" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['image'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/banners/'.$rec_edit['image']; ?>" id="showimage" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="banners" 
                                                            data-folder="banners" 
                                                            data-delfield="image" 
                                                            data-delimg="<?php echo $rec_edit['image']; ?>" 
                                                            data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                        <?php }else{ ?>
                                                            <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                        <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="alt" class="form-label">Image Alt <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Alt Text is a brief text description of an image."></span></label>
                                                        <input type="text" class="form-control" name="alt" id="alt" value="<?php echo (isset($rec_edit['alt']))?$rec_edit['alt']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="" class="form-label">Content</label>
                                                    <textarea id="content" name="content" class="form-control"><?php  echo (isset($rec_edit['content']))?$rec_edit['content']:''; ?></textarea>
                                                </div>
                                                <div class="col-xxl-5 col-md-5">
                                                    <div>
                                                        <label for="ban_status" class="form-label">Status <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Active status means this banner is published in the website and inactive status means not published in the website."></span></label>
                                                        <select name="ban_status" class="form-control">
                                                            <option value="1" <?php echo (isset($rec_edit)&&$rec_edit['status']==1)?'selected':''; ?>>Active</option>
                                                            <option value="0" <?php echo (isset($rec_edit)&&empty($rec_edit['status']))?'selected':''; ?>>In-Active</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="sort_sr" class="form-label">Sort <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Image sorting series"></span></label>
                                                        <input type="number" class="form-control" min="0" name="sort_sr" id="sort_sr" value="<?php echo (isset($rec_edit['sort_sr']))?$rec_edit['sort_sr']:''; ?>" />
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-7">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Manage Banners</h4>
                                            <div class="flex-shrink-0">
                                                <a href="<?php echo base_url.'export?t='.base64_encode('banners'); ?>" type="button" class="btn btn-soft-info btn-sm shadow-none downloadbcp">
                                                    <i class="mdi mdi-cloud-download"></i> Download CSV Backup
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="myTable" class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">Sort</th>
                                                            <th scope="col">Image</th>
                                                            <th scope="col">Assign</th>
                                                            <th scope="col">Added On</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($banners as $res){ ?>
                                                            <?php $category=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `categories`.`name` FROM `categories` WHERE `id`='".$res['category_id']."'")); ?>
                                                            <tr>
                                                                <td><?php echo $res['sort_sr']; ?></td>
                                                                <td data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="<?php echo $res['alt']; ?>">
                                                                    <?php if(!empty($res['image'])){ ?>
                                                                    <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/banners/'.$res['image']; ?>">
                                                                    <img src="<?php echo base_url.'public/uploads/banners/'.$res['image']; ?>" alt="<?php echo $res['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                    </a>
                                                                    <?php }else{ ?>
                                                                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $res['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    if(!empty($category)){
                                                                        echo $category['name'];
                                                                    }else{
                                                                        echo "<span class='text-muted'>Parent Banner</span>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td><?php echo date("d, M Y", strtotime($res['created_at'])); ?></td>
                                                                <td>
                                                                    <div class='form-check form-switch'>
                                                                    <?php if($res['status']==1){ ?>
                                                                        <input class='form-check-input statusbtn' value='<?php echo $res['id']; ?>' data-tablename='banners' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                    <?php }else{ ?>
                                                                        <input class='form-check-input statusbtn' value='<?php echo $res['id']; ?>' data-tablename='banners' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                    <?php } ?>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <a href="<?php echo base_url.'admin/banner/edit/'.base64_encode($res['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                    <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                    data-delid="<?php echo $res['id']; ?>" 
                                                                    data-delimg="<?php echo $res['image']; ?>" 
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
            </form>
        </div>
    </div>

<?php include "../components/admin/admin_upper_footer.php"; ?>
<!-- summernote -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<!-- end Summernote -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>
<script>
    //==============Upload Image Show
    image.onchange = evt => {
        $('#showimage').show();
    const [file] = image.files
    if (file) {
        showimage.src = URL.createObjectURL(file)
    }
    }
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
                }
            ]
        });
    });
</script>

<script>
    $(document).ready(function() {
    var t = $('#content').summernote({
            height: 100
        });
    });
</script>

<script>
    //----- banner Form Submit js Code
    $(document).ready(function() {
        $('#bannerForm').submit(function(event){
            event.preventDefault();
            if($('#e_id').val()==""){
                if(bannerForm.image.value==""){
                    bannerForm.image.focus();
                    return false;
                }
            }
            if(bannerForm.alt.value==""){
                bannerForm.alt.focus();
                return false;
            }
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
                        if(dataResult.Code==203){
                            $('#bannerForm').trigger('reset');
                            $('#content').summernote('empty');
                            $('#showimage').slideUp();
                            Alert.success('Banner successfully added to storage list.','Success',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==204){
                            Alert.success('Banner successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                window.location.href=url+"admin/banner";
                            }, 2500);
                        }else if(dataResult.Code==205){
                            Alert.warning('Display image size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==206){
                            Alert.warning('The URL slug has already been created. Please enter a unique slug name. ','Warning',{displayDuration: 6000, pos: 'top'});
                        }
                    }
                });
        });
    });
</script>

<script>
    // --- delete Banner
    $(document).ready(function() {
        $('.warnbtn').click(function(){
            alert('Products in this banner are');
        });
    });
</script>

<script>
    // --- delete Banner
    $(document).ready(function() {
        $('.delBtn').click(function(){
            var delid=$(this).attr('data-delid');
            var delimg=$(this).attr('data-delimg');
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    delid:delid,
                    delimg:delimg,
                    type: 22,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==204){
                            Alert.trash('Banner has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete banner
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