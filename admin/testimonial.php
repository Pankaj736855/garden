<?php include "../config/config.php"; ?>
<?php include "../modal/admin/testimonialmodal.php"; ?>
<?php
$urllink="testimonial";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">

    <div class="page-content">
        <div class="container-fluid">
            <form id="testimonialForm">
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
                                                    <input type="hidden" name="e_img" id="e_img" value="<?php echo (isset($rec_edit['image']))?$rec_edit['image']:''; ?>">
                                                    <input type="hidden" name="e_id" id="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                    <input type="hidden" name="type" value="25">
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
                                            <h4 class="card-title mb-0 flex-grow-1">Add New Testimonial</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-4">
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                                    <input id="name" name="name" class="form-control" value="<?php echo (isset($rec_edit['name']))?$rec_edit['name']:''; ?>" />
                                                </div>
                                                <div class="col-xxl-9 col-md-9">
                                                    <label for="designation" class="form-label">Designation</label>
                                                    <input id="designation" name="designation" class="form-control" value="<?php echo (isset($rec_edit['designation']))?$rec_edit['designation']:''; ?>" />
                                                </div>
                                                <div class="col-xxl-3 col-md-3">
                                                    <label for="rating" class="form-label">Rating</label>
                                                    <input type="number" id="rating" name="rating" min="0" max="5" class="form-control" value="<?php echo (isset($rec_edit['rating']))?$rec_edit['rating']:''; ?>" />
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="" class="form-label">Leave Review</label>
                                                    <textarea id="content" name="content" class="form-control"><?php  echo (isset($rec_edit['content']))?$rec_edit['content']:''; ?></textarea>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="image" class="form-label">Image</label>
                                                        <input type="file" class="form-control" name="image" id="image" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['image'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/testimonial/'.$rec_edit['image']; ?>" id="showimage" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="testimonial" 
                                                            data-folder="testimonial" 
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
                                                <div class="col-xxl-5 col-md-5">
                                                    <div>
                                                        <label for="test_status" class="form-label">Status <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Active status means this testimonial is published in the website and inactive status means not published in the website."></span></label>
                                                        <select name="test_status" class="form-control">
                                                            <option value="1" <?php echo (isset($rec_edit)&&$rec_edit['status']==1)?'selected':''; ?>>Active</option>
                                                            <option value="0" <?php echo (isset($rec_edit)&&empty($rec_edit['status']))?'selected':''; ?>>In-Active</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-7">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Manage Testimonials</h4>
                                            <div class="flex-shrink-0">
                                                <a href="<?php echo base_url.'export?t='.base64_encode('testimonial'); ?>" type="button" class="btn btn-soft-info btn-sm shadow-none downloadbcp">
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
                                                            <th scope="col">Name</th>
                                                            <th scope="col">Image</th>
                                                            <th scope="col">Rating</th>
                                                            <th scope="col">Added On</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($testimonials as $res){ ?>
                                                            <?php $category=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `categories`.`name` FROM `categories` WHERE `id`='".$res['category_id']."'")); ?>
                                                            <tr>
                                                                <td></td>
                                                                <td><?php echo $res['name']; ?> (<?php echo $res['designation']; ?>)</td>
                                                                <td>
                                                                    <?php if(!empty($res['image'])){ ?>
                                                                    <a data-fancybox="gallery" href="<?php echo base_url.'public/uploads/testimonial/'.$res['image']; ?>">
                                                                    <img src="<?php echo base_url.'public/uploads/testimonial/'.$res['image']; ?>" alt="<?php echo $res['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                    </a>
                                                                    <?php }else{ ?>
                                                                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="<?php echo $res['alt']; ?>" class="avatar-xs shadow" loading="lazy">
                                                                    <?php } ?>
                                                                </td>
                                                                <td><?php echo $res['rating']; ?> Star</td>
                                                                <td><?php echo date("d, M Y", strtotime($res['created_at'])); ?></td>
                                                                <td>
                                                                    <div class='form-check form-switch'>
                                                                    <?php if($res['status']==1){ ?>
                                                                        <input class='form-check-input statusbtn' value='<?php echo $res['id']; ?>' data-tablename='testimonial' data-fieldname='status' checked type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                    <?php }else{ ?>
                                                                        <input class='form-check-input statusbtn' value='<?php echo $res['id']; ?>' data-tablename='testimonial' data-fieldname='status' type='checkbox' name='status' id='flexSwitchCheckDefault' data-bs-toggle='tooltip' data-bs-placement='top' title='Status active / in-active'>
                                                                    <?php } ?>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <a href="<?php echo base_url.'admin/testimonial/edit/'.base64_encode($res['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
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
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
                }
            ]
        });
    });
</script>

<script>
    //----- testimonial Form Submit js Code
    $(document).ready(function() {
        $('#testimonialForm').submit(function(event){
            event.preventDefault();
            if(testimonialForm.name.value==""){
                testimonialForm.name.focus();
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
                            $('#testimonialForm').trigger('reset');
                            $('#showimage').slideUp();
                            Alert.success('Testimonial successfully added to storage list.','Success',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==204){
                            Alert.success('Testimonial successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                window.location.href=url+"admin/testimonial";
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
    // --- delete testimonial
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
                    type: 26,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==204){
                            Alert.trash('Testimonial has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete testimonial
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
                            $('#e_img').val('');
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