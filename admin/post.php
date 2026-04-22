<?php include "../config/config.php"; ?>
<?php include "../modal/admin/postmodal.php"; ?>
<?php
$pagelink="post";
$urllink="post";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<?php include "../components/admin/admin_header.php"; ?>

    <div class="page-content">
        <div class="container-fluid">
            <form id="postForm">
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
                                                    <a href="<?php echo base_url.'admin/manage/post'; ?>" class="btn btn-info shadow-none"> Go to All Post</a>
                                                    <input type="hidden" name="e_img" value="<?php echo (isset($rec_edit['image']))?$rec_edit['image']:''; ?>">
                                                    <input type="hidden" name="e_bc_img" value="<?php echo (isset($rec_edit['bc_img']))?$rec_edit['bc_img']:''; ?>">
                                                    <input type="hidden" name="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                    <input type="hidden" name="type" value="15">
                                                    <button class="btn btn-dark waves-effect waves-light subbtn" type="submit">Add new post</button>
                                                    <button class="btn btn-dark waves-effect waves-light waitbtn" type="button" style="display: none;">Please wait..</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-7">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Add New Post</h4>
                                        </div><!-- end card header -->
                                        <div class="card-body">
                                            <div class="row gy-4">
                                                <div class="col-xxl-8 col-md-8">
                                                    <div>
                                                        <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="name" id="name" value="<?php echo (isset($rec_edit['name']))?$rec_edit['name']:''; ?>" />
                                                        <small>Keep your post titles under 60 characters. Write heading that describe the topic content. Contextualize for Your Audience.</small>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="author" class="form-label">Author name</label>
                                                        <input type="text" class="form-control" name="author" id="author" value="<?php echo (isset($rec_edit['author']))?$rec_edit['author']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                <label for="slug" class="form-label">Slug <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="The part of a URL that identifies a particular page on a website in an easy-to-read form."></span> <span class="text-danger">*</span></label>
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text" id="basic-addon2"><?php echo base_url; ?></span>
                                                        <input type="text" name="slug" id="slug" value="<?php echo (isset($rec_edit['slug']))?$rec_edit['slug']:''; ?>" class="form-control" placeholder="slug">
                                                        <span class="input-group-text sluggenbtn" id="basic-addon2" style="cursor: pointer;"><span class="mdi mdi-reload"></span></span>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="tag_line" class="form-label">Excerpt <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Use this tagline to give a brief overview of the post."></span></label>
                                                        <textarea class="form-control" name="tag_line" id="tag_line"><?php echo (isset($rec_edit['tag_line']))?$rec_edit['tag_line']:''; ?></textarea>
                                                        <small>A short extract from writing.</small>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <div>
                                                        <label for="cat_ids" class="form-label">Parent category</label>
                                                        <select class="form-control js-example-basic-multiple" name="cat_ids[]" id="cat_ids" multiple="multiple">
                                                            <?php echo getCategoryoptionList(); ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="image" class="form-label">Display image</label>
                                                        <input type="file" class="form-control" name="image" id="image" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['image'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/post/'.$rec_edit['image']; ?>" id="showimage" class="img-thumbnail mt-1" width="80px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="categories" 
                                                            data-folder="post" 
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
                                                        <label for="bc_img" class="form-label">Breadcrumb image</label>
                                                        <input type="file" class="form-control" name="bc_img" id="bc_img" accept="image/*" />
                                                        <div>
                                                        <?php if(!empty($rec_edit['bc_img'])){ ?>
                                                            <img src="<?php echo base_url.'public/uploads/post/'.$rec_edit['bc_img']; ?>" id="showimage2" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                            <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                            data-tablename="categories" 
                                                            data-folder="post" 
                                                            data-delfield="bc_img" 
                                                            data-delimg="<?php echo $rec_edit['bc_img']; ?>" 
                                                            data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                        <?php }else{ ?>
                                                            <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage2" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                        <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="bc_alt" class="form-label">Breadcrumb Image Alt <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Alt Text is a brief text description of an image."></span></label>
                                                        <input type="text" class="form-control" name="bc_alt" id="bc_alt" value="<?php echo (isset($rec_edit['bc_alt']))?$rec_edit['bc_alt']:''; ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12">
                                                    <label for="" class="form-label">Content</label>
                                                    <textarea id="content" name="content" class="form-control"><?php  echo (isset($rec_edit['content']))?$rec_edit['content']:''; ?></textarea>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="tag_line" class="form-label">Date <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Set your post publishing date"></span></label>
                                                        <input type="date" class="form-control" name="date" id="date" value="<?php echo (isset($rec_edit))?$rec_edit['date']:date('Y-m-d'); ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="tag_line" class="form-label">Time <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Set your post publishing time"></span></label>
                                                        <input type="time" class="form-control" name="time" id="time" value="<?php echo (isset($rec_edit))?$rec_edit['time']:date('H:i'); ?>" />
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="status" class="form-label">Status <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If the status is Published then it means the post is automatically uploaded to your website as per the time and date and if the status is Unpublished then the post is not uploaded to your website."></span></label>
                                                        <select name="status" class="form-control">
                                                            <option value="1" <?php echo (isset($rec_edit)&&$rec_edit['status']==1)?'selected':''; ?>>Publish</option>
                                                            <option value="" <?php echo (isset($rec_edit)&&empty($rec_edit['status']))?'selected':''; ?>>Unpublish</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-5">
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
                                                        <label for="head_codes" class="form-label">Head Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another head code for this post then write the code here."></span></label>
                                                        <textarea class="form-control" rows="6" name="head_codes" id="head_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['head_codes']))?$rec_edit['head_codes']:''; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                    <div>
                                                        <label for="body_codes" class="form-label">Body Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another body code for this post then write the code here."></span></label>
                                                        <textarea class="form-control" rows="6" name="body_codes" id="body_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['body_codes']))?$rec_edit['body_codes']:''; ?></textarea>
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
<!-- summernote -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<!-- end Summernote -->

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    //==============Upload Image Show
    image.onchange = evt => {
        $('#showimage').show();
    const [file] = image.files
    if (file) {
        showimage.src = URL.createObjectURL(file)
    }
    }

    bc_img.onchange = evt => {
        $('#showimage2').show();
    const [file] = bc_img.files
    if (file) {
        showimage2.src = URL.createObjectURL(file)
    }
    }

    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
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
    //----- Form Submit js Code
    $(document).ready(function() {
        $('#postForm').submit(function(event){
            event.preventDefault();
            if(postForm.name.value==""){
                postForm.name.focus();
            }else if(postForm.slug.value==""){
                postForm.slug.focus();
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
                        if(dataResult.Code==230){
                            $('#postForm').trigger('reset');
                            $('#content').summernote('empty');
                            $('#showimage').slideUp();
                            $('#showimage2').slideUp();
                            Alert.success('Post successfully added to storage list.','Success',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==231){
                            Alert.success('Post successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            setTimeout(function () {
                                window.location.href=url+"admin/manage/post";
                            }, 2500);
                        }else if(dataResult.Code==227){
                            Alert.warning('Display image size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==228){
                            Alert.warning('Breadcrumb image size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==229){
                            Alert.warning('The URL slug has already been created. Please enter a unique slug name. ','Warning',{displayDuration: 6000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
</script>

<script>
    // --- delete post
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
                            Alert.trash('Post has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                        }else if(dataResult.Code==226){
                            Alert.warning('You cannot delete this category because this category is the parent category of post ','Warning',{displayDuration: 6000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
    // --- end delete post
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