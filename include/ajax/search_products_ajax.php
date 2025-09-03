<?php
include ('../../dbsetting/vars_config.php');
include ('../../dbsetting/classdbconection.php');
include ('../../functions/functions.php');
$dblms = new dblms();

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['searchWord'])){

    $searchWord = $data['searchWord'];



    $response = ['status' => 'failure', 'products' => []]; 

    $query = $dblms->querylms('SELECT * FROM '.PRODUCT.' WHERE is_deleted = 0 AND pdt_title LIKE "%'.$searchWord.'%"');
    $results = [];
   
    while($row = mysqli_fetch_array($query)){
        $results[] = $row;
    }
    
    if (count($results) > 0) {
        $response['status'] = 'success';
        $response['products'] = $results;
    } else {
        $response['status'] = 'failure';
        $response['products'] = []; 
    }
    echo json_encode($response);
}