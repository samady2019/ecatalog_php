<?php
    include('db/db.php');
    $db= new Db;
    $cate_id = $_POST['id'];
    $data = array();
    $postData = $db->getData("tbl_sub_cate","*","status=1&&cate_id=$cate_id","id","0","100");
    
    if($postData != '0'){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "name" => $row[2]
            );
        }
    }
    echo json_encode($data);
?>