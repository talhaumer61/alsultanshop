<?php
$query = $dblms->querylms('SELECT *
                            FROM '.SUBCATEGORY.'
                            WHERE subcat_id = "'.LMS_EDIT_ID.'"
                            AND is_deleted  = 0
                          ');
$row = mysqli_fetch_array($query);
echo'
<form method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="card-body">
        <div class="mb-4" class="form-group">
            <label class="mb-1">Category <span class="text-danger">*</span></label>
            <select class="form-control" name="id_cat">
                <option>Select</option>';
                $query = $dblms->querylms('SELECT cat_title, cat_id
                                            FROM '.CATEGORY.'
                                            WHERE cat_status  = 1
                                            AND is_deleted    = 0
                                          ');
                if(mysqli_num_rows($query) > 0){
                  while($valCat = mysqli_fetch_array($query)){                    
                    echo'<option value="'.$valCat['cat_id'].'" '.($valCat['cat_id'] == $row['id_cat'] ? 'selected' : '').'>'.$valCat['cat_title'].'</option>';
                  }
                }
                echo'
            </select>
        </div>
        <div class="mb-4" class="form-group">
            <label class="mb-1">Status <span class="text-danger">*</span></label>
            <select class="form-control" name="subcat_status">
                <option>Select</option>';
                foreach (get_status() as $key => $value) {
                  echo'<option value="'.$key.'" '.($key == $row['subcat_status'] ? 'selected' : '').'>'.$value.'</option>';
                }
                echo'
            </select>
        </div>
        <div class="mb-4">
            <label class="mb-1">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" placeholder="write title here...." name="subcat_title" value="'.$row['subcat_title'].'" required>
        </div>
        <div class="mb-4">
            <label class="mb-1">Photo</label>
            <input class="form-control" type="file" id="formFile" name="subcat_photo" accept=".jpeg, .jpg, .png, .gif">
        </div>
        <div class="mb-4">
            <label class="mb-1">Description</label>
            <textarea class="form-control" cols="4" rows="6" placeholder="write a description here.." name="subcat_desc">'.$row['subcat_desc'].'</textarea>
        </div>
        <button class="btn btn-primary" type="submit" name="submit_edit">Edit '.moduleName(false).'</button>
    </div>
</form>';
?>