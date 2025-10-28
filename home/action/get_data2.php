<?php
    include('../../admin/action/db/db.php');
    $db= new Db;
    $postData = $db->getData("tbl_sub_cate", "*", "status=1 && cate_id=$cate_id", "od DESC", "0", "15");
    $data = array();
    if($postData != '0'){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "name" => $row[1],
            );
        }
    }
    echo json_encode($data);
?>