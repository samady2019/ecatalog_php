<?php
include('../../admin/action/db/db.php');
$db = new Db;
$cate_data = $db->getData("tbl_category", "id,name", "status=1", "id DESC", "0", "15");
$data = array();
if ($cate_data != '0') {
    foreach ($cate_data as $row) {
        $postData = $db->getData("tbl_product", "*", "status= 1 && cate_id = $row[0]", "id DESC", "0", "8");
        $data2 = array();
        if ($postData != '0') {
            foreach ($postData as $val) {
                $myImg = $val[5];
                $myImg = explode(" ", $myImg);
                $data2[] = array(
                    "id" => $val[0],
                    "name" => $val[1],
                    "price" => $val[2],
                    "img" => $myImg[0],
                );
            }
        }
        $data[] = array(
            "id" => $row[0],
            "name" => $row[1],
            "product" => $data2,
        );
    }
}
echo json_encode($data);
