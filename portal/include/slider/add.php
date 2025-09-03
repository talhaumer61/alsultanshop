<?php
echo'
<form method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="card-body">
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Status <span class="text-danger">*</span></label>
                <select class="form-control" name="status" id="status">
                    <option>Select</option>';
                    foreach (get_status() as $key => $value) {
                        echo'<option value="'.$key.'">'.$value.'</option>';
                    }
                    echo'
                </select>
            </div>
        </div>        
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Heading <span class="text-danger">*</span></label>
                <input class="form-control" id="heading" name="heading" required />
            </div>
            <div class="col">
                <label class="mb-1">Sub Heading <span class="text-danger">*</span></label>
                <input class="form-control" id="sub_heading" name="sub_heading" required />
            </div>
        </div> 
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Slider Photo <span class="text-danger">*</span><span class="text-warning">(1920px * 766px)</span></label>
                <input class="form-control" type="file" id="formFile" required name="photo" accept=".jpeg, .jpg, .png, .gif">
            </div>
        </div>        
        <button class="btn btn-primary" type="submit" name="submit_add">Add '.moduleName(false).'</button>
        <a href="'.moduleName().'.php" class="btn btn-danger"> Cancel</a>
    </div>
</form>';
?>