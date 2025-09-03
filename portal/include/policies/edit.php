<?php
$condition = array ( 
                     'select'       =>  "id, status, type, description"
                    ,'where' 	    =>  array( 
                                                 'is_deleted'   => 0
                                                ,'id'           => cleanvars(LMS_EDIT_ID)
                                            )
                    ,'return_type'  =>  'single' 
                   ); 
$row = $dblms->getRows(POLICIES, $condition);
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
            <div class="col">
                <label class="mb-1">Type <span class="text-danger">*</span></label>
                <select class="form-control" name="type" id="type">
                    <option>Select</option>';
                    foreach (get_policies() as $key => $value) {
                        echo'<option value="'.$key.'" '.($key == $row['type'] ? 'selected' : '').'>'.$value.'</option>';
                    }
                    echo'
                </select>
            </div>
        </div>        
        <div class="row mb-2 form-group">
            <div class="col">
                <label class="mb-1">Policy Description <span class="text-danger">*</span></label>
                <textarea class="form-control" id="ckeditor1" name="description" required>'.html_entity_decode(html_entity_decode($row['description'])).'</textarea>
            </div>
        </div>        
        <button class="btn btn-primary" type="submit" name="submit_edit">Edit '.moduleName(false).'</button>
        <a href="'.moduleName().'.php" class="btn btn-danger"> Cancel</a>
    </div>
</form>';
?>