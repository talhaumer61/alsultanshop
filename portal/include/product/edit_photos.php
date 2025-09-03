<?php
include '../../dbsetting/vars_config.php';
include '../../dbsetting/dbclass.php';
include '../../include/functions/functions.php';
$policiesArray = get_color();
$dblms = new dbecom();

echo'
<div class="modal-dialog modal-dialog-centered">
  <div class="modal-content">
    <div class="modal-header border-bottom-0 py-2">
      <h5 class="modal-title">Edit Photo</h5>
      <a href="javascript:;" class="primaery-menu-close" data-bs-dismiss="modal">
        <i class="material-icons-outlined">close</i>
      </a>
    </div>
    <form method="post" enctype="multipart/form-data" autocomplete="off">
      <input type="hidden" value="'.LMS_EDIT_ID.'" name="id">  
      <input type="hidden" value="'.$_GET['photo_id'].'" name="photo_id">  
      <input type="hidden" value="'.$_GET['photo_name'].'" name="photo_name">
      <div class="modal-body">
          <div class="card-body" id="card">
              <div class="row mb-3 form-group">
                  <div class="col">             
                      <label class="mb-1">Status <span class="text-danger">*</span></label>
                      <select class="form-control" id="photo_status" name="photo_status" required>
                          <option>Select</option>';
                          foreach (get_status() as $key => $value) {
                              echo'<option value="'.$key.'" '.($key == $_GET['photo_status'] ? 'selected' : '').'>'.$value.'</option>';
                          }
                          echo'
                      </select>
                  </div>
              </div>
          </div>
          <div class="card-body" id="card">
            <div class="row mb-3 form-group">
                <div class="col">             
                    <label class="mb-1">Color <span class="text-danger">*</span></label>
                    <select class="form-control" id="pdt_status" name="photo_color_id" required>
                        <option>Select</option>';
                        foreach ($policiesArray  as $values) {
                            echo'<option value="'.$values['id'].'" '.($_GET['photo_color_id'] == $values['id'] ? 'selected' : '').'>'.$values['title'].'</option>';
                        }
                        echo'
                    </select>
                </div>
            </div>
          </div>              
          <div class="card-body" id="card">
            <div class="row mb-2 form-group">             
              <div class="col">
                <label class="mb-1">Photo</label>
                <input class="form-control" type="file" id="formFile" name="pdt_photo" accept=".jpeg, .jpg, .png, .gif">
              </div>
            </div>
          </div>
      </div>
      <div class="modal-footer border-top-0">
        <button type="button" class="btn btn-grd-danger" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-grd-info" id="btn-add" type="submit" name="edit_photo">Update</button>
      </div>
    </form>
  </div>
</div>
';
