<?php include "../config/config.php"; ?>
<?php include "../modal/admin/metatagsmodal.php"; ?>
<?php
$urllink="meta_tags";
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
                                                        <a href="<?php echo base_url.'admin/dashboard'; ?>" class="btn btn-success shadow-none"><i class="mdi mdi-arrow-left-thin align-middle me-1"></i> Back</a>
                                                        <a href="<?php echo base_url.'admin/sitemap'; ?>" class="btn btn-info shadow-none"> <span class="mdi mdi-sitemap-outline"></span> Add Sitemap</a>
                                                        <input type="hidden" name="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                        <input type="hidden" name="type" value="10">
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
                                                <h4 class="card-title mb-0 flex-grow-1">Add page meta tags</h4>
                                            </div><!-- end card header -->
                                            <div class="card-body">
                                                <div class="row gy-4">
                                                    <div class="col-xxl-12 col-md-12">
                                                        <div>
                                                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="name" id="name" value="<?php echo (isset($rec_edit['name']))?$rec_edit['name']:''; ?>" />
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-12 col-md-12">
                                                    <label for="slug" class="form-label">Slug <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter your page slug here"></span> <span class="text-danger">*</span></label>
                                                        <div class="input-group mb-3">
                                                            <input type="text" name="slug" id="slug" value="<?php echo (isset($rec_edit['slug']))?$rec_edit['slug']:''; ?>" class="form-control" placeholder="slug">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">SEO Tags</h4>
                                            </div><!-- end card header -->
                                            <div class="card-body">
                                                <div class="row gy-4">
                                                    <div class="col-xxl-12 col-md-12 mb-0">
                                                        <div>
                                                            <label for="meta_title" class="form-label">Meta title <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="The text that is displayed on search engine result pages and browser tabs to indicate the topic of a webpage."></span></label>
                                                            <input type="text" class="form-control" name="meta_title" id="meta_title" value="<?php echo (isset($rec_edit['meta_title']))?$rec_edit['meta_title']:''; ?>" />
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                        <div>
                                                            <label for="meta_keyword" class="form-label">Meta keyword <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Meta keywords are a specific type of meta tags that appear in the HTML code of a web page and help tell search engines what the topic of the page is."></span></label>
                                                            <input type="text" class="form-control" value="<?php echo (isset($rec_edit['meta_keyword']))?$rec_edit['meta_keyword']:''; ?>" name="meta_keyword" id="meta_keyword" />
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                        <div>
                                                            <label for="meta_desc" class="form-label">Meta desc <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Generally informs and interests users with a short, relevant summary of what a particular page is about."></span></label>
                                                            <textarea class="form-control" name="meta_desc" id="meta_desc"><?php echo (isset($rec_edit['meta_desc']))?$rec_edit['meta_desc']:''; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                        <div>
                                                            <label for="head_codes" class="form-label">Head Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another head code for this page then write the code here."></span></label>
                                                            <textarea class="form-control" rows="6" id="head_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['head_codes']))?$rec_edit['head_codes']:''; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                        <div>
                                                            <label for="body_codes" class="form-label">Body Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another body code for this page then write the code here."></span></label>
                                                            <textarea class="form-control" rows="6" id="body_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['body_codes']))?$rec_edit['body_codes']:''; ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-7">
                                        <div class="card">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">Manage page meta tags</h4>
                                                <div class="flex-shrink-0">
                                                    <a href="<?php echo base_url.'export?t='.base64_encode('meta_tags'); ?>" type="button" class="btn btn-soft-info btn-sm shadow-none downloadbcp">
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
                                                                <th scope="col">Slug</th>
                                                                <th scope="col">Added On</th>
                                                                <th scope="col">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($meta_tags as $tags){ ?>
                                                                <tr>
                                                                    <td></td>
                                                                    <td><?php echo $tags['name']; ?></td>
                                                                    <td><?php echo $tags['slug']; ?></td>
                                                                    <td><?php echo date("d, M Y", strtotime($tags['created_at'])); ?></td>
                                                                    <td>
                                                                        <a href="<?php echo base_url.'admin/meta-tags/edit/'.base64_encode($tags['id']); ?>" class="mr-2 btn btn-sm btn-soft-info edit-list"><i class="mdi mdi-pencil-outline"></i></a>
                                                                        <a href="javascript:void(0)" class="btn btn-sm btn-soft-danger remove-list delBtn" 
                                                                        data-delid="<?php echo $tags['id']; ?>" 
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
    //----- Page Form Submit js Code
    $(document).ready(function() {
        $('#metatagForm').submit(function(event){
            event.preventDefault();
            if(metatagForm.name.value==""){
                metatagForm.name.focus();
            }else if(metatagForm.slug.value==""){
                metatagForm.slug.focus();
            }else{
                $('.waitbtn').show();
                $('.subbtn').hide();
                var head_codes = btoa($('#head_codes').val());
                var body_codes = btoa($('#body_codes').val());
                var formData = $('#metatagForm').serialize() + '&head_codes='+head_codes + '&body_codes='+body_codes;
                $.ajax({
                    type:'POST',
                    url: url+'controller/admincontroller.php',
                    data:formData,
                    success:function(data){
                        $('.waitbtn').hide();
                        $('.subbtn').show();
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==220){
                            $('#metatagForm').trigger('reset');
                            Alert.success('Page meta tags successfully added to storage list.','Success',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==221){
                            Alert.success('Page meta tags successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                window.location.href=url+"admin/meta-tags";
                            }, 1500);
                        }else if(dataResult.Code==219){
                            Alert.warning('The URL slug has already been created. Please enter a unique slug name. ','Warning',{displayDuration: 6000, pos: 'top'});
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
            var delId=$(this).attr('data-delId');
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    id:delId,
                    fieldname:'id',
                    table:'meta_tags',
                    type: 11,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==222){
                            Alert.trash('Page meta tags has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete page
</script>

<?php include "../components/admin/admin_footer.php"; ?>