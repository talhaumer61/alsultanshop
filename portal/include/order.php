<?php
include (moduleName().'/query.php');
echo'
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">eCommerce</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">'.moduleName(false).'</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">';
		if(LMS_VIEW == 'detail'){
			echo'
			<div class="btn-group">
				<a href="'.moduleName().'.php" class="btn btn-primary btn-sm"><i class="fas fa-reply"></i> Back</a>
			</div>';
		}
		echo'
	</div>
</div>
<div class="card mt-4">
    <div class="card-body">';
        if (LMS_VIEW == 'detail') {
            include ''.moduleName().'/detail.php';
        } else {
            include ''.moduleName().'/list.php';
        }
        echo'
    </div>
</div>';