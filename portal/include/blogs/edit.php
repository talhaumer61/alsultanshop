<?php
$condition = array ( 
                     'select'       =>  "blog_id, blog_status, blog_title, blog_detail, meta_title, meta_desc"
                    ,'where' 	    =>  array( 
                                                 'is_deleted'   => 0
                                                ,'blog_id'           => cleanvars(LMS_EDIT_ID)
                                            )
                    ,'return_type'  =>  'single' 
                   ); 
$row = $dblms->getRows(BLOGS, $condition);
echo'
<form method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="card-body">        
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Title <span class="text-danger">*</span></label>
                <input class="form-control" id="blog_title" name="blog_title" required value="'.$row['blog_title'].'" />
            </div>
        </div>
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Status <span class="text-danger">*</span></label>
                <select class="form-control" name="blog_status" id="blog_status">
                    <option>Select</option>';
                    foreach (get_status() as $key => $value) {
                        echo'<option value="'.$key.'" '.($key == $row['blog_status'] ? 'selected' : '').'>'.$value.'</option>';
                    }
                    echo'
                </select>
            </div>
        </div> 
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Photo <span class="text-warning">(1920px * 766px)</span></label>
                <input class="form-control" type="file" id="formFile" name="photo" accept=".jpeg, .jpg, .png, .gif">
            </div>
        </div>
        
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Detail</label>
                <textarea class="form-control" id="ckeditor1" name="blog_detail">'.html_entity_decode(html_entity_decode($row['blog_detail'])).'</textarea>
            </div>
        </div>
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Meta Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" placeholder="" name="meta_title" value="'.$row['meta_title'].'">
            </div>
        </div>
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Meta Description <span class="text-danger">*</span></label>
                <textarea class="form-control" rows="3" required placeholder="" name="meta_desc">'.$row['meta_desc'].'</textarea>
            </div>
        </div>         
        <button class="btn btn-primary" type="submit" name="submit_edit">Edit '.moduleName(false).'</button>
        <a href="'.moduleName().'.php" class="btn btn-danger"> Cancel</a>
    </div>
</form>';
?>