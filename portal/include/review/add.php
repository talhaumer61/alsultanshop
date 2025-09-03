<?php
echo'
<form method="POST" enctype="multipart/form-data" autocomplete="off">
  <div class="card-body" id="card">
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" placeholder="Enter Name" name="rev_name" required>
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Photo <span class="text-danger">*</span></label>
        <input class="form-control" type="file" id="formFile"  name="rev_photo" accept=".jpeg, .jpg, .png, .gif">
      </div>
      <div class="col">
        <label class="mb-1" for="rating">Rating (1-5 Stars)</label>
        <select id="rating" name="rating" class="form-control" required>
            <option value="">Select a rating</option>';
            for($i=1; $i<= 5; $i++){
              echo'<option value="'.$i.'">'.$i.' Star</option>';
            }
            echo'
        </select>
      </div>
    </div>
    <div class="row mb-2 form-group">
      <div class="col">
        <label class="mb-1">Description</label>
        <textarea class="form-control" cols="4" rows="6" placeholder="write a description here.." name="rev_desc"></textarea>
      </div>
    </div>
    <button class="btn btn-primary mt-2" id="btn-add" name="submit_add">Add '.moduleName(false).'</button>
  </div>
</form>';