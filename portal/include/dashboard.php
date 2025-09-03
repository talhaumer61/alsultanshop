<?php
echo'
<div class="row">
	<div class="col-12 d-flex align-items-stretch">
		<div class="card w-100 overflow-hidden rounded-4">
			<div class="card-body position-relative p-4">
				<div class="d-flex align-items-center gap-3">
					<div class="">
						<p class="mb-0 fw-semibold">Welcome back</p>
						<h4 class="fw-semibold mb-0 fs-4 mb-0">'.$_SESSION['USER_INFO']['LOGIN_FULLNAME'].'!</h4>
					</div>
				</div>
				<center style="margin-top: 9rem; margin-bottom: 9rem;"><h3>Welcome to '.SITE_NAME.'</h3></center>
			</div>
		</div>
	</div>
</div>';