<?php
$query = $dblms->querylms('SELECT * 
                            FROM '.CATEGORY.' 
                            WHERE cat_id    = '.cleanvars(LMS_EDIT_ID).'
                            AND is_deleted  = 0
                        ');
$row = mysqli_fetch_array($query);
echo'
<form method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="card-body">
        <div class="mb-4" class="form-group">
            <label class="mb-1">Status <span class="text-danger">*</span></label>
            <select class="form-control" name="cat_status">
                <option>Select</option>';
                foreach (get_status() as $key => $value) {
                  echo'<option value="'.$key.'" '.($key == $row['cat_status'] ? 'selected' : '').'>'.$value.'</option>';
                }
                echo'
            </select>
        </div>
        <div class="mb-4">
            <label class="mb-1">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" placeholder="write title here...." name="cat_title" value="'.$row['cat_title'].'" required>
        </div>
        <div class="mb-4">
            <label class="mb-1">Photo</label>
            <input class="form-control" type="file" id="formFile" name="cat_photo" accept=".jpeg, .jpg, .png, .gif">
        </div>
        <div class="mb-4">
            <label class="mb-1">Description</label>
            <textarea class="form-control" cols="4" rows="6" placeholder="write a description here.." name="cat_desc">'.$row['cat_desc'].'</textarea>
        </div>
        <button class="btn btn-info" type="submit" name="submit_edit">Edit '.moduleName(false).'</button>
    </div>
</form>';
?>