<?php
include (moduleName().'/query.php');
echo'
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">ECommerce</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">'.moduleName(false).'</li>
			</ol>
		</nav>
	</div>
    <div class="ms-auto">
        '.((isset($_GET['view']) || isset($_GET['edit_id'])) ? '' :  
        '<div class="btn-group">
            <a class="btn btn-primary" onclick="showAjaxModalZoom(\'include/newsletter/add.php\');" role="button">Add '.moduleName(false).'</a>
        </div>').' 
    </div>
</div>
<div class="card mt-4">
	<div class="card-body">';
		if(LMS_VIEW == 'add') {
            include (moduleName().'/add.php');
        } else if (!empty($_GET['edit_id'])) {
            include (moduleName().'/edit.php');
        } else {
            include (moduleName().'/list.php');
        }
        echo'
    </div>
</div>';
?>
<script>
    document.querySelectorAll('[id^="ckeditor"]').forEach(function(element) {
        CKEDITOR.replace(element);
    });
</script>
