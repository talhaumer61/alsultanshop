<script>
$(document).ready(function() {  
  document.querySelectorAll('[id^="ckeditor"]').forEach(function(element) {
    CKEDITOR.replace(element);
  });
    $('#id_cat').on('change', function() {
        var id_cat = $(this).val();
        if (id_cat) {
            $.ajax({
                url: 'sub.php',
                type: "POST",
                data: {
                    id_cat: id_cat
                },
                success: function(data) {
                    $('#id_subcat').html(data);
                }
            });
        }
    });
  });
  var AddImage = document.getElementById('add_images');
    AddImage.addEventListener('click', function(){
      var newElement = document.createElement('div');
      newElement.classList.add('row', 'mb-2', 'form-group');
      newElement.innerHTML = `            
                              <div class="input-group">
                                <input class="form-control" type="file" required name="pdt_photo[]" accept=".jpeg, .jpg, .png, .gif">
                                <button type="button" class="btn btn-outline-danger" onclick="removeImageField(this)" title="Remove Image">
                                    <i class="fa fa-times"></i>
                                </button>
                              </div>`

      var imageRows = document.querySelectorAll('#card .row.form-group input[type="file"]');
      var lastImageRow = imageRows[imageRows.length - 1].closest('.row.form-group');
      lastImageRow.parentNode.insertBefore(newElement, lastImageRow.nextSibling);
    });

    function removeImageField(icon) {
    var rowToRemove = icon.closest('.row.form-group');
    rowToRemove.remove();
  }
</script>