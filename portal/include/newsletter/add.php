<?php
echo '
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 py-2">
                <h5 class="modal-title">Add Email</h5>
                <a href="javascript:;" class="primaery-menu-close" data-bs-dismiss="modal">
                    <i class="material-icons-outlined">close</i>
                </a>
            </div>
            <form method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="modal-body">
                    <div class="card-body" id="card">
                        <div class="row mb-3 form-group">             
                            <div class="col">
                                <label class="mb-1">Email <span class="text-danger">*</span></label>
                                <input class="form-control" type="email" id="formFile" required name="email">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-grd-danger" data-bs-dismiss="modal">Close</button>
                    <button  class="btn btn-grd-info mx-2" id="btn-add" type="submit" name="add_email">Add Email</button>
                </div>
            </form>
        </div>
    </div>
';
