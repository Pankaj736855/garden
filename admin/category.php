<?php include "../config/config.php"; ?>
<?php include "../modal/admin/categorymodal.php"; ?>
<?php
$urllink="category";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<?php include "../components/admin/admin_header.php"; ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">

    <div class="page-content">
        <div class="container-fluid">
            <form id="categoryForm">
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
                                                    <a href="<?php echo base_url.'admin/category-catalog'; ?>" class="btn btn-info shadow-none"> Add Catalog Details</a>
                                                    <input type="hidden" name="e_img" value="<?php echo (isset($rec_edit['image']))?$rec_edit['image']:''; ?>">
                                                    <input type="hidden" name="e_bc_image" value="<?php echo (isset($rec_edit['bc_image']))?$rec_edit['bc_image']:''; ?>">
                                                    <input type="hidden" name="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                    <input type="hidden" name="type" value="2">
                                                    <button class="btn btn-dark waves-effect waves-light subbtn" type="submit">Add new category</button>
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
                                            <h4 class="card-title mb-0 flex-grow-1">Add New Categories</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-4">
                                                <p class="mb-0">Add new category</p>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="name" id="name" value="<?php echo (isset($rec_edit['name']))?$rec_edit['name']:''; ?>" />
                                                        <small>The name is how it appears on your site.</small>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                <label for="slug" class="form-label">Slug <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="The part of a URL that identifies a particular page on a website in an easy-to-read form."></span> <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" name="slug" id="slug" value="<?php echo (isset($rec_edit['slug']))?$rec_edit['slug']:''; ?>" class="form-control" placeholder="slug">
                                                        <span class="input-group-text sluggenbtn" id="basic-addon2" style="cursor: pointer;">Generate</span>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="parent_id" class="form-label">Parent category</label>
                                                        <select class="form-control" name="parent_id" id="parent_id">
                                                            <option value=""></option>
                                                            <?php echo getCategoryoptionList(); ?>
                                                        </select>
                                                        <small>Assign a parent term to create a hierarchy. The term Jazz, for example, would be the parent of Bebop and Big Band.</small>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="tag_line" class="form-label">Tag content <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Use this tagline to give a brief overview of the category."></span></label>
                                                        <textarea class="form-control" name="tag_line" id="tag_line"><?php echo (isset($rec_edit['tag_line']))?$rec_edit['tag_line']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="image" class="form-label">Display image</label>
                                                        <input type="file" class="form-control" name="image" id="image" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['image'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/category/'.$rec_edit['image']; ?>" id="showimage" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="categories" 
                                                            data-folder="category" 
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
                                                
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="bc_image" class="form-label">Breadcrumb image</label>
                                                        <input type="file" class="form-control" name="bc_image" id="bc_image" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['bc_image'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/category/'.$rec_edit['bc_image']; ?>" id="showimage2" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="categories" 
                                                            data-folder="category" 
                                                            data-delfield="bc_image" 
                                                            data-delimg="<?php echo $rec_edit['bc_image']; ?>" 
                                                            data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                        <?php }else{ ?>
                                                            <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage2" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                        <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="bc_alt" class="form-label">Image Alt <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Alt Text is a brief text description of an image."></span></label>
                                                        <input type="text" class="form-control" name="bc_alt" id="bc_alt" value="<?php echo (isset($rec_edit['bc_alt']))?$rec_edit['bc_alt']:''; ?>" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="" class="form-label">Content</label>
                                                    <textarea id="content" name="content" class="form-control"><?php  echo (isset($rec_edit['content']))?$rec_edit['content']:''; ?></textarea>
                                                </div>
                                                <div class="col-xxl-5 col-md-5">
                                                    <div>
                                                        <label for="cat_status" class="form-label">Status <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Active status means this category is published in the website and inactive status means not published in the website."></span></label>
                                                        <select name="cat_status" class="form-control">
                                                            <option value="1" <?php echo (isset($rec_edit)&&$rec_edit['status']==1)?'selected':''; ?>>Active</option>
                                                            <option value="0" <?php echo (isset($rec_edit)&&empty($rec_edit['status']))?'selected':''; ?>>In-Active</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="sr" class="form-label">Short Order</label>
                                                        <input type="text" class="form-control" name="sr" id="sr" value="<?php echo (isset($rec_edit['sr']))?$rec_edit['sr']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="common_status" class="form-label">Featured <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Checked status means this category is highlight in the website."></span></label>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" value="1" <?php echo (isset($rec_edit)&&$rec_edit['common_status']==1)?'checked':''; ?> type="checkbox" name="common_status" id="common_status" aria-label="Status active / in-active">
                                                        </div>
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
                                                        <label for="head_codes" class="form-label">Head Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another head code for this category then write the code here."></span></label>
                                                        <textarea class="form-control" rows="6" name="head_codes" id="head_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['head_codes']))?$rec_edit['head_codes']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                    <div>
                                                        <label for="body_codes" class="form-label">Body Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another body code for this category then write the code here."></span></label>
                                                        <textarea class="form-control" rows="6" name="body_codes" id="body_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['body_codes']))?$rec_edit['body_codes']:''; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-7">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Manage categories</h4>
                                            <div class="flex-shrink-0">
                                                <a href="<?php echo base_url.'export?t='.base64_encode('categories'); ?>" type="button" class="btn btn-soft-info btn-sm shadow-none downloadbcp">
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
                                                            <th scope="col">Category</th>
                                                            <th scope="col">Slug</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Added On</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php echo getCategoryList(); ?>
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
    
    bc_image.onchange = evt => {
        $('#showimage2').show();
    const [file] = bc_image.files
    if (file) {
        showimage2.src = URL.createObjectURL(file)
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
    $(document).ready(function() {
    var t = $('#content').summernote({
            height: 100
        });
    });
</script>

<script>
    //----- Category Form Submit js Code
    $(document).ready(function() {
        $('#categoryForm').submit(function(event){
            event.preventDefault();
            if(categoryForm.name.value==""){
                categoryForm.name.focus();
            }else if(categoryForm.slug.value==""){
                categoryForm.slug.focus();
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
                        if(dataResult.Code==203){
                            $('#categoryForm').trigger('reset');
                            $('#content').summernote('empty');
                            $('#showimage').slideUp();
                            Alert.success('Category successfully added to storage list.','Success',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==204){
                            Alert.success('Category successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                window.location.href=url+"admin/category";
                            }, 2500);
                        }else if(dataResult.Code==205){
                            Alert.warning('Display image size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==206){
                            Alert.warning('The URL slug has already been created. Please enter a unique slug name. ','Warning',{displayDuration: 6000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
</script>

<script>
    // --- delete category
    $(document).ready(function() {
        $('.warnbtn').click(function(){
            alert('Products in this category are');
        });
    });
</script>

<script>
    // --- delete category
    $(document).ready(function() {
        $('.delBtn').click(function(){
            var delId=$(this).attr('data-delId');
            var delImg=$(this).attr('data-delImg');
            if(confirm("You won't be able to revert this!")){
            $(this).parent().parent().remove();
                $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    delId:delId,
                    delImg:delImg,
                    type: 3,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==204){
                            Alert.trash('Category has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }else if(dataResult.Code==226){
                            Alert.warning('You cannot delete this category because this category is the parent category of products ','Warning',{displayDuration: 6000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete category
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

<script>
    $(document).ready(function() {
        $('.sluggenbtn').click(function() {
            var name = $('#name').val();
            var slug = generateSlug(name);
            $('#slug').val(slug);
        });
        $('#name').keyup(function(){
            var name = $('#name').val();
            var slug = generateSlug(name);
            $('#slug').val(slug);
        });
    });

    function generateSlug(text) {
        return text
        .trim() // Remove leading and trailing spaces
        .toLowerCase() // Convert to lowercase
        .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
        .replace(/\s+/g, '-') // Replace spaces with hyphens
        .replace(/-+/g, '-') // Replace multiple hyphens with a single hyphen
        .substring(0, 100); // Optional: limit the length of the slug
    }
</script>
<?php include "../components/admin/admin_footer.php"; ?>