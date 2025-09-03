<?php
$query = $dblms->querylms('SELECT *
                            FROM '.PRODUCT.'
                            WHERE pdt_id    = "'.LMS_EDIT_ID.'"
                            AND is_deleted  = 0
                          ');
$row = mysqli_fetch_array($query);
echo'
<form method="post" enctype="multipart/form-data" autocomplete="off">
  <div class="card-body">
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Title <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="write title here...." name="pdt_title" value="'.$row['pdt_title'].'">
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Category <span class="text-danger">*</span></label>
        <select class="form-control" name="id_cat" id="id_cat">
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
      <div class="col">
        <label class="mb-1">Sub Category <span class="text-danger">*</span></label>
        <select class="form-control" name="id_subcat" id="id_subcat">
          <option>Select</option>';
          $sqlSubCat = $dblms->querylms('SELECT subcat_title, subcat_id
                                          FROM '.SUBCATEGORY.'
                                          WHERE subcat_status = 1
                                          AND is_deleted      = 0
                                          AND id_cat          = "'.$row['id_cat'].'"
                                        ');
          if(mysqli_num_rows($sqlSubCat) > 0){
            while($valSubCat = mysqli_fetch_array($sqlSubCat)){                    
              echo'<option value="'.$valSubCat['subcat_id'].'" '.($valSubCat['subcat_id'] == $row['id_subcat'] ? 'selected' : '').'>'.$valSubCat['subcat_title'].'</option>';
            }
          }
          echo'
        </select>
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Price <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Price" name="pdt_price" value="'.$row['pdt_price'].'">
      </div>
      <div class="col">
        <label class="mb-1">Discount %<span class="text-danger">(Optional)</span></label>
        <input type="text" class="form-control" placeholder="Enter Price" name="pdt_discount" value="'.$row['pdt_discount'].'">
      </div>
      <div class="col">
        <label class="mb-1">Status <span class="text-danger">*</span></label>
        <select class="form-control" id="pdt_status" name="pdt_status">
          <option>Select</option>';
          foreach (get_status() as $key => $value) {
            echo'<option value="'.$key.'" '.($key == $row['pdt_status'] ? 'selected' : '').'>'.$value.'</option>';
          }
          echo'
        </select>
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1" for="rating">Rating (1-5 Stars)</label>
        <select id="rating" name="pdt_rating" class="form-control" required>
            <option value="">Select a rating</option>';
            for($i=1; $i<= 5; $i++){
              echo'<option value="'.$i.'" '.($i == $row['pdt_rating'] ? 'selected' : '').'>'.$i.' Star</option>';
            }
            echo'
        </select>
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Short Description <span class="text-danger">*</span></label>
        <textarea class="form-control" rows="3" required placeholder="write a description here.." name="pdt_short_desc">'.html_entity_decode($row['pdt_short_desc']).'</textarea>
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Description</label>
        <textarea class="form-control" id="ckeditor1" name="pdt_long_desc">'.html_entity_decode(html_entity_decode($row['pdt_long_desc'])).'</textarea>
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
        <textarea class="form-control" rows="3" required placeholder="" name="meta_desc">'.html_entity_decode(html_entity_decode($row['meta_desc'])).'</textarea>
      </div>
    </div>   
    <button class="btn btn-primary" type="submit" name="submit_edit">Edit '.moduleName(false).'</button>
    <a href="'.moduleName().'.php" class="btn btn-danger"> Cancel</a>
  </div>
</form>';
?>