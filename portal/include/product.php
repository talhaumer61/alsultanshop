<?php
include (moduleName().'/query.php');
echo'
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">E - Commerce</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">'.moduleName(false).'</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">';
		
			if(LMS_VIEW == 'add'){
				echo'<a href="?view=add" class="btn btn-primary" role="button">Add '.moduleName(false).'</a>';
			} else if (LMS_VIEW == 'photos'){
				echo'<a class="btn btn-sm btn-primary" onclick="showAjaxModalZoom(\'include/product/add_photos.php?edit_id='.LMS_EDIT_ID.'\');" role="button">Add '.moduleName(LMS_VIEW).'</a>';
			}else{
				echo'<a href="?view=add" class="btn btn-primary" role="button">Add '.moduleName(false).'</a>';
			}
		echo'
		</div>
	</div>
</div>
<div class="card mt-4">
	<div class="card-body">';
		if(LMS_VIEW == 'add') {
            include (moduleName().'/add.php');
        } else if (LMS_VIEW == 'edit') {
            include (moduleName().'/edit.php');
        } else if(LMS_VIEW == 'photos'){
            include (moduleName().'/photos.php');
		} else {
            include (moduleName().'/list.php');
        }
        echo'
    </div>
</div>';
include (moduleName().'/script.php');
?>