<?php
$condition = array ( 
                     'select'       =>  "id, status, heading, sub_heading"
                    ,'where' 	    =>  array( 
                                                 'is_deleted'   => 0
                                                ,'id'           => cleanvars(LMS_EDIT_ID)
                                            )
                    ,'return_type'  =>  'single' 
                   ); 
$row = $dblms->getRows(SLIDERS, $condition);
echo'
<form method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="card-body">
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Status <span class="text-danger">*</span></label>
                <select class="form-control" name="status" id="status">
                    <option>Select</option>';
                    foreach (get_status() as $key => $value) {
                        echo'<option value="'.$key.'" '.($key == $row['status'] ? 'selected' : '').'>'.$value.'</option>';
                    }
                    echo'
                </select>
            </div>
        </div>        
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Heading <span class="text-danger">*</span></label>
                <input class="form-control" id="heading" name="heading" required value="'.$row['heading'].'" />
            </div>
            <div class="col">
                <label class="mb-1">Sub Heading <span class="text-danger">*</span></label>
                <input class="form-control" id="sub_heading" name="sub_heading" required value="'.$row['sub_heading'].'" />
            </div>
        </div> 
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Slider Photo <span class="text-warning">(1920px * 766px)</span></label>
                <input class="form-control" type="file" id="formFile" name="photo" accept=".jpeg, .jpg, .png, .gif">
            </div>
        </div>        
        <button class="btn btn-primary" type="submit" name="submit_edit">Edit '.moduleName(false).'</button>
        <a href="'.moduleName().'.php" class="btn btn-danger"> Cancel</a>
    </div>
</form>';
?>