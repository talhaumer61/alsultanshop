<?php
include '../../dbsetting/vars_config.php';
include '../../dbsetting/dbclass.php';
include '../../include/functions/functions.php';
$policiesArray = get_color();
$dblms = new dbecom();
$query = $dblms->querylms('SELECT pdt_title FROM '.PRODUCT.' WHERE pdt_id = '.LMS_EDIT_ID.'');
$row = mysqli_fetch_array($query);
echo '
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 py-2">
                <h5 class="modal-title">Add Photo</h5>
                <a href="javascript:;" class="primaery-menu-close" data-bs-dismiss="modal">
                    <i class="material-icons-outlined">close</i>
                </a>
            </div>
            <form method="post" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" value="'.LMS_EDIT_ID.'" name="id">
                <input type="hidden" class="form-control" value="'.$row['pdt_title'].'" placeholder="write title here...." name="pdt_title">   
                <div class="modal-body">
                    <div class="card-body" id="card">
                        <div class="row mb-3 form-group">
                            <div class="col">             
                                <label class="mb-1">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="pdt_status" name="photo_status" required>
                                    <option>Select</option>';
                                    foreach (get_status() as $key => $value) {
                                        echo'<option value="'.$key.'">'.$value.'</option>';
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
                                        echo'<option value="'.$values['id'].'">'.$values['title'].'</option>';
                                    }
                                    echo'
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" id="card">
                        <div class="row mb-2 form-group">             
                            <div class="col">
                                <label class="mb-1">Photo <span class="text-danger">*</span></label>
                                <i class="fa fa-plus-circle ms-2" style="font-size:18px; cursor:pointer" data-bs-toggle="tooltip" title="Add Images" id="add_images"></i>
                                <input class="form-control" type="file" id="formFile" required name="pdt_photo[]" accept=".jpeg, .jpg, .png, .gif">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-grd-danger" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-grd-info" id="btn-add" type="submit" name="add_photo[]">Add Photo</button>
                </div>
            </form>
        </div>
    </div>
';

?>
<script>
var AddImage = document.getElementById('add_images');
AddImage.addEventListener('click', function(){
    var newElement = document.createElement('div');
    newElement.classList.add('row', 'mb-2', 'form-group');
    newElement.innerHTML = `            
                              <div class="col d-flex align-items-center">
                                <input class="form-control" type="file" required name="pdt_photo[]" accept=".jpeg, .jpg, .png, .gif">
                                <button type="button" class="btn btn-outline-danger d-block" onclick="removeImageField(this)" title="Remove Image">
                                    <i class="fa fa-times"></i>
                                </button>
                              </div>`;

    var imageRows = document.querySelectorAll('#card .row.form-group input[type="file"]');
    var lastImageRow = imageRows[imageRows.length - 1].closest('.row.form-group');
    lastImageRow.parentNode.insertBefore(newElement, lastImageRow.nextSibling);
});

function removeImageField(button) {
    var row = button.closest('.row.form-group');
    row.remove();
}
</script>
