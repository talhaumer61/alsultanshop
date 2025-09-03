<?php 
if(isset($_GET['cat_id'])){
    $query = $dblms->querylms('SELECT * FROM '.SUBCATEGORY.' WHERE id_cat = '.$_GET['cat_id'].' AND is_deleted = 0 AND subcat_status  = 1');
    if(mysqli_num_rows($query) > 0){
        while($row = mysqli_fetch_array($query)){
           echo'<option value="'.$row['subcat_id'].'">'.$row['subcat_title'].'</option>';
        }
    }
}
?>