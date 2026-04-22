<?php include "../config/config.php"; ?>
<?php include "../modal/admin/productmodal.php"; ?>
<?php
$pagelink="product";
$urllink="product";
?>
<?php include "../components/admin/admin_upper_header.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<?php include "../components/admin/admin_header.php"; ?>
<style>
.loadimgsmsg {
	background: #fbfbfb;
	padding: 10px 16px;
}
.closimgsbtn {
	position: absolute;
	right: 4px;
	top: 2px;
	cursor: pointer;
}
.img-input {
	width: 22px;
	position: absolute;
	bottom: 0px;
	left: 8px;
	font-size: 10px;
	padding: 1px;
	border-radius: 20px;
	border: 1px dashed #ccc;
	text-align: center;
}
</style>
    <div class="page-content">
        <div class="container-fluid">
            <form id="productForm">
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
                                                    <a href="<?php echo base_url.'admin/dashboard'; ?>" class="btn btn-danger shadow-none"><i class="mdi mdi-arrow-left-thin align-middle me-1"></i> Back</a>
                                                    <a href="<?php echo base_url.'admin/manage/product'; ?>" class="btn btn-info shadow-none">Product List</a>
                                                    <input type="hidden" name="e_img" value="<?php echo (isset($rec_edit['display_img']))?$rec_edit['display_img']:''; ?>">
                                                    <input type="hidden" name="e_back_img" value="<?php echo (isset($rec_edit['back_img']))?$rec_edit['back_img']:''; ?>">
                                                    <input type="hidden" name="e_images" id="e_images" value="<?php echo (isset($rec_edit['images']))?base64_encode($rec_edit['images']):''; ?>">
                                                    <input type="hidden" name="e_id" value="<?php echo (isset($rec_edit['id']))?$rec_edit['id']:''; ?>">
                                                    <input type="hidden" name="type" value="4">
                                                    <button class="btn btn-dark waves-effect waves-light subbtn" type="submit">Save</button>
                                                    <button class="btn btn-dark waves-effect waves-light waitbtn" type="button" style="display: none;">Please wait..</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-7">
                                            <div class="card">
                                                <div class="card-header align-items-center d-flex">
                                                    <h4 class="card-title mb-0 flex-grow-1">Add New Products</h4>
                                                </div><!-- end card header -->
                                                <div class="card-body">
                                                    <div class="row gy-4">
                                                        <p class="mb-0">Add new product</p>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="name" id="name" value="<?php echo (isset($rec_edit['name']))?$rec_edit['name']:''; ?>" />
                                                                <small>The name is how it appears on your site.</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                        <label for="slug" class="form-label">Slug <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="The part of a URL that identifies a particular page on a website in an easy-to-read form."></span> <span class="text-danger">*</span></label>
                                                            <div class="input-group mb-3">
                                                                <input type="text" name="slug" id="slug" value="<?php echo (isset($rec_edit['slug']))?$rec_edit['slug']:''; ?>" class="form-control" placeholder="slug">
                                                                <span class="input-group-text sluggenbtn" id="basic-addon2" style="cursor: pointer;"><span class="mdi mdi-reload"></span></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="packing" class="form-label">Packing / Size</label>
                                                                <input type="text" class="form-control" name="packing" id="packing" value="<?php echo (isset($rec_edit['packing']))?$rec_edit['packing']:''; ?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="p_type" class="form-label">Type</label>
                                                                <input type="text" class="form-control" name="p_type" id="p_type" value="<?php echo (isset($rec_edit['type']))?$rec_edit['type']:''; ?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-12 col-md-12">
                                                            <div>
                                                                <label for="tag_line" class="form-label">Tag content <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Use this tagline to give a brief overview of the product."></span></label>
                                                                <textarea class="form-control" name="tag_line" id="tag_line"><?php echo (isset($rec_edit['tag_line']))?$rec_edit['tag_line']:''; ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-12 col-md-12">
                                                            <div>
                                                                <label for="cat_ids" class="form-label">Assign category</label>
                                                                <select class="form-control js-example-basic-multiple" name="cat_ids[]" id="cat_ids" multiple="multiple">
                                                                    <?php echo getCategoryoptionList(); ?>
                                                                </select>
                                                                <small>Assign product categories.</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="display_img" class="form-label">Display image</label>
                                                                <input type="file" class="form-control" name="display_img" id="display_img" accept="image/*" />
                                                                <div>
                                                                <?php if(!empty($rec_edit['display_img'])){ ?>
                                                                    <img src="<?php echo base_url.'public/uploads/products/'.$rec_edit['display_img']; ?>" id="showimage" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                                    <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                                    data-tablename="products" 
                                                                    data-folder="products" 
                                                                    data-delfield="display_img" 
                                                                    data-delimg="<?php echo $rec_edit['display_img']; ?>" 
                                                                    data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                                <?php }else{ ?>
                                                                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                                <?php } ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="display_img_alt" class="form-label">Image Alt <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Alt Text is a brief text description of an image."></span></label>
                                                                <input type="text" class="form-control" name="display_img_alt" id="display_img_alt" value="<?php echo (isset($rec_edit['display_img_alt']))?$rec_edit['display_img_alt']:''; ?>" />
                                                            </div>
                                                        </div>

                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="back_img" class="form-label">Display back image</label>
                                                                <input type="file" class="form-control" name="back_img" id="back_img" accept="image/*" />
                                                                <div>
                                                                <?php if(!empty($rec_edit['back_img'])){ ?>
                                                                    <img src="<?php echo base_url.'public/uploads/products/'.$rec_edit['back_img']; ?>" id="showimage2" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                                    <span class="mdi mdi-trash-can-outline text-danger imgdel" 
                                                                    data-tablename="products" 
                                                                    data-folder="products" 
                                                                    data-delfield="back_img" 
                                                                    data-delimg="<?php echo $rec_edit['back_img']; ?>" 
                                                                    data-delid="<?php echo $rec_edit['id']; ?>"></span>
                                                                <?php }else{ ?>
                                                                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" id="showimage2" class="img-thumbnail mt-1" width="60px" alt="No image">
                                                                <?php } ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="back_img_alt" class="form-label">Back Image Alt <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Alt Text is a brief text description of an image."></span></label>
                                                                <input type="text" class="form-control" name="back_img_alt" id="back_img_alt" value="<?php echo (isset($rec_edit['back_img_alt']))?$rec_edit['back_img_alt']:''; ?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-12 col-md-12">
                                                            <label for="content" class="form-label">Content</label>
                                                            <p><b>Note: Please use this tag</b> #div <b>if you want to break the div</b></p>
                                                            <textarea id="content" name="content" class="form-control"><?php  echo (isset($rec_edit['content']))?$rec_edit['content']:''; ?></textarea>
                                                        </div>

                                                        <hr>

                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="regular_price" class="form-label">Regular price</label>
                                                                <input type="text" class="form-control" name="regular_price" id="regular_price" value="<?php echo (isset($rec_edit['regular_price']))?$rec_edit['regular_price']:''; ?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="sale_price" class="form-label">Sale price</label>
                                                                <input type="text" class="form-control" name="sale_price" id="sale_price" value="<?php echo (isset($rec_edit['sale_price']))?$rec_edit['sale_price']:''; ?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="qty" class="form-label">Quantity</label>
                                                                <input type="number" class="form-control" name="qty" id="qty" min="0" value="<?php echo (isset($rec_edit['qty']))?$rec_edit['qty']:''; ?>" />
                                                            </div>
                                                        </div>

                                                        <div class="col-xxl-6 col-md-6">
                                                            <label for="">Stock status</label>
                                                            <div class="border p-2 rounded">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="stock_status" id="stock_status1" value="1" <?php echo (isset($rec_edit)&&$rec_edit['stock_status']==1)?'checked':''; ?>>
                                                                    <label class="form-check-label" for="stock_status1">
                                                                        In stock
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="stock_status" id="stock_status2" value="0" <?php echo (isset($rec_edit)&&$rec_edit['stock_status']==0)?'checked':''; ?>>
                                                                    <label class="form-check-label" for="stock_status2">
                                                                        Out of stock
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-xxl-5 col-md-5">
                                                            <div>
                                                                <label for="pro_status" class="form-label">Status <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Active status means this product is published in the website and inactive status means not published in the website."></span></label>
                                                                <select name="pro_status" class="form-control">
                                                                    <option value="1" <?php echo (isset($rec_edit)&&$rec_edit['status']==1)?'selected':''; ?>>Active</option>
                                                                    <option value="0" <?php echo (isset($rec_edit)&&empty($rec_edit['status']))?'selected':''; ?>>In-Active</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-6 col-md-6">
                                                            <div>
                                                                <label for="seriesnum" class="form-label">In Order</label>
                                                                <input type="number" min='0' class="form-control" name="seriesnum" id="seriesnum" value="<?php echo (isset($rec_edit['seriesnum']))?$rec_edit['seriesnum']:''; ?>" />
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="card">
                                                <div class="card-header align-items-center d-flex">
                                                    <h4 class="card-title mb-0 flex-grow-1">Multiple Images</h4>
                                                </div><!-- end card header -->
                                                <div class="card-body">
                                                    <div class="row gy-4">

                                                        <div class="field">
                                                            <label for="files" class="btn btn-success material-shadow-none py-4" style="font-size: 14px;">
                                                                Upload Images
                                                                <i class="mdi mdi-file-image-plus align-middle me-1"></i>
                                                            </label><br>
                                                            <input type="file" id="files" name="files[]" multiple hidden />
                                                        </div>
                                                        <?php
                                                        if(isset($rec_edit)){
                                                            $imagesdata=mysqli_query($conn,"SELECT * FROM `product_images` WHERE `p_id`='".$rec_edit['id']."' ORDER BY `sort` ASC");
                                                            foreach($imagesdata as $image){
                                                        ?>
                                                        <div class="oldimgs position-relative" style="width: auto;">
                                                            <span class="mdi mdi-trash-can-outline imgsdelbtn" 
                                                            data-delid="<?php echo $image['id']; ?>" 
                                                            data-delimg="<?php echo $image['filename']; ?>"
                                                            data-delfield="id"
                                                            data-tablename="product_images"
                                                            data-folder="products"></span>
                                                            <img src="<?php echo base_url.'public/uploads/products/'.$image['filename']; ?>" class="imageThumb" alt="">
                                                            <input type="text" class="img-input" value="<?php echo $image['sort']; ?>" data-imgid="<?php echo $image['id']; ?>">
                                                        </div>
                                                        <?php } } ?>

                                                        <div class="loadimgsmsg">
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
                                                                <label for="head_codes" class="form-label">Head Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another head code for this product then write the code here."></span></label>
                                                                <textarea class="form-control" rows="6" name="head_codes" id="head_codes" placeholder="Type here </>"><?php echo (isset($rec_edit['head_codes']))?$rec_edit['head_codes']:''; ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-12 col-md-12 mb-0 mt-2">
                                                            <div>
                                                                <label for="body_codes" class="form-label">Body Codes <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="If you want to add another body code for this product then write the code here."></span></label>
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
    display_img.onchange = evt => {
        $('#showimage').show();
    const [file] = display_img.files
        if (file) {
            showimage.src = URL.createObjectURL(file)
        }
    }

    //==============Upload Image Show
    back_img.onchange = evt => {
        $('#showimage2').show();
    const [file] = back_img.files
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
    //----- Product Form Submit js Code
    $(document).ready(function() {
        $('#productForm').submit(function(event){
            event.preventDefault();
            if(productForm.name.value==""){
                productForm.name.focus();
            }else if(productForm.slug.value==""){
                productForm.slug.focus();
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
                        if(dataResult.Code==212){
                            Alert.success('Product successfully added to storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            $('#productForm').trigger('reset');
                            $('#content').summernote('empty');
                            $('#showimage').slideUp();
                            $('#showimage2').slideUp();
                            $('.pip').remove();
                            $('.loadimgsmsg').html(dataResult.filesmsg);
                            $('#cat_ids').val([]).trigger('change');
                        }else if(dataResult.Code==213){
                            Alert.success('Product successfully updated in storage list.','Success',{displayDuration: 5000, pos: 'top'});
                            $('.loadimgsmsg').html(dataResult.filesmsg);
                            setTimeout(function () {
                                window.location.href=url+"admin/manage/product";
                            }, 2500);
                        }else if(dataResult.Code==210){
                            Alert.warning('Display image size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==211){
                            Alert.warning('Display back image size exceeds 1 MB limit. ','Warning',{displayDuration: 5000, pos: 'top'});
                        }else if(dataResult.Code==207){
                            Alert.warning('The URL slug has already been created. Please enter a unique slug name. ','Warning',{displayDuration: 6000, pos: 'top'});
                        }
                    }
                });
            }
        });
    });
</script>

<script>
    // --- delete images
    $(document).ready(function() {
        $('.imgsdelbtn').click(function(){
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
                    type: 6,
                },
                success: function(data){
                    var dataResult = JSON.parse(data);
                    if(dataResult.Code==215){
                        Alert.trash('Image has been successfully deleted ','Deleted',{displayDuration: 4000, pos: 'top'});
                    }
                }
                });
            }
        });
    });
    // --- end delete images
</script>

<script>
    // --- delete image
    $(document).ready(function() {
        $('.imgdel').click(function(){
            var delid=$(this).attr('data-delid');
            var delimg=$(this).attr('data-delimg');
            var delfield=$(this).attr('data-delfield');
            var tablename=$(this).attr('data-tablename');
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

<script>
    var selectedfiles;
    var selectedfile;
    var fileIndex;
    $(document).ready(function () {
    if (window.File && window.FileList && window.FileReader) {
        $("#files").on("change", function (e) {
        $('.pip').remove();
        var files = e.target.files,
            selectedfiles = files;
        console.log(selectedfiles);
        filesLength = files.length;

        for (var i = 0; i < filesLength; i++) {
            selectedfile = files[i];
            fileIndex = i;
            // console.log(i, f);

            var fileReader = new FileReader();
            fileReader.onload = function (e) {
            var file = e.target;
            $(
                '<span class="pip">' +
                '<img class="imageThumb" src="' +
                e.target.result +
                '" title="' +
                selectedfile.name +
                '"/>' +
                '<br/><span class="removeimg" onclick="removeImage(\'' +
                selectedfile.name +
                "')\">Remove image</span>" +
                "</span>"
            ).insertAfter("#files");

            $(".removeimg").click(function () {
                $(this).parent(".pip").remove();
            });
            };
            fileReader.readAsDataURL(selectedfile);
        }
        });
    } else {
        alert("Your browser doesn't support to File API");
    }
    });

    function removeImage(name) {
    selectedfiles = document.getElementById("files").files;
    var final = [];
    $.each(selectedfiles, function (index, value) {
        if (value.name !== name) {
        console.log(value);
        final.push(value);
        }
    });
    console.log("List", final);
    document.getElementById("files").files = new FileListItem(final);
    }

    function FileListItem(a) {
    a = [].slice.call(Array.isArray(a) ? a : arguments);
    for (var c, b = (c = a.length), d = !0; b-- && d; ) d = a[b] instanceof File;
    if (!d)
        throw new TypeError(
        "expected argument to FileList is File or array of File objects"
        );
    for (b = new ClipboardEvent("").clipboardData || new DataTransfer(); c--; )
        b.items.add(a[c]);
    return b.files;
    }
</script>

<script>
    $(document).on('click','.closimgsbtn', function(){
        $('.loadimgsmsg').html('');
    });
</script>

<script>
    $(document).ready(function(){
        $('.img-input').keyup(function(){
            var imgid=$(this).data('imgid');
            var imgval=$(this).val();
            $.ajax({
                url : url+'controller/admincontroller.php',
                type : 'post',
                data : {
                    imgid:imgid,
                    imgval:imgval,
                    type: 14,
                },
                    success: function(data){
                        var dataResult = JSON.parse(data);
                        if(dataResult.Code==225){
                            Alert.success('Image sorting updated successfully ','Success',{displayDuration: 2000, pos: 'top'});
                        }
                    }
                });
        });
    });
</script>
<?php include "../components/admin/admin_footer.php"; ?>