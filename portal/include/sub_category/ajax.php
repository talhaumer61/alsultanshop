<?php 
if(isset($_GET['cat_title'])) {
    $category_title = $_GET['cat_title'];
    echo "Received category_id: " . $category_title;
    $query = $dblms->querylms('SELECT cat_id, cat_title FROM '.CATEGORY.' WHERE  cat_title = '.$category_title.'');
    if(mysqli_num_rows($query) > 0){
        while ($row = mysqli_fetch_array($query)) {
            echo '<option value="'.$row['cat_id'].'">'.$row['cat_title'].'</option>';
        }
    }
   
}
?>