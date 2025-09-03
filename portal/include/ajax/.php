<?php
echo'Continue';
include '../../dbsetting/vars_config.php';
include '../../dbsetting/dbclass.php';
include '../functions/functions.php';
if(isset($_GET['id'])){
    echo'Continue';
    $dblms = new dbecom();
    $query = $dblms->querylms('SELECT * FROM '.SUBCATEGORY.' WHERE id_cat = '.$_GET['id'].'');
    if(mysqli_num_rows($query) > 0){
        echo'
        <select class="form-control" name="subcat_id" id="subcat_id">
            <option>Select</option>';                    
            while($row = mysqli_fetch_array($query)){
                echo'<option value="'.$row['subcat_id'].'">'.$row['subcat_title'].'</option>';
            }
            echo'
        </select>';
    }
}
if(isset($_GET['ip'])) {
    $cat_id = $_GET['ip'];
    echo "Received ID: " . $cat_id; // Debugging output
} else {
    echo "ID not received";
}
?>
?>