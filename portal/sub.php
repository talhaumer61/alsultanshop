<?php 
include 'dbsetting/vars_config.php';
include 'dbsetting/dbclass.php';
include 'include/functions/functions.php';
$dblms = new dbecom();

if(isset($_POST['id_cat'])){
    $category_id = $_POST['id_cat'];
    $query = $dblms->querylms('SELECT * FROM '.SUBCATEGORY.' WHERE id_cat = '.$category_id .'');
    if(mysqli_num_rows($query) > 0){
        echo'<option value="">Select</option>';
        while($row = mysqli_fetch_array($query)){
           echo'<option value="'.$row['subcat_id'].'">'.$row['subcat_title'].'</option>';
        }
    } else {
        echo'<option value="">Select Category First...</option>';
    }
}

if(isset($_GET['str'])){
    $dblms = new dbecom();
    $query = $dblms->querylms('SELECT * FROM '.CATEGORY.'');
    if(mysqli_num_rows($query) > 0){
        while($row = mysqli_fetch_array($query)){
           echo'<option value="'.$row['cat_id'].'">'.$row['cat_title'].'</option>';
        }
    }
}

if(isset($_GET['substr'])){
    $dblms = new dbecom();
    $query = $dblms->querylms('SELECT * FROM '.SUBCATEGORY.'');
    if(mysqli_num_rows($query) > 0){
        while($row = mysqli_fetch_array($query)){
           echo'<option value="'.$row['subcat_id'].'">'.$row['subcat_title'].'</option>';
        }
    }
}
?>