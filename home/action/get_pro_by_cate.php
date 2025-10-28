<?php
include('../../admin/action/db/db.php');
$db = new Db;
$tbl="tbl_product";
$con = $_POST['con'];
$od = $_POST['od'];
$s = $_POST['s'];
$e = $_POST['e'];
$rowCount = $db->countData($tbl,$con);
$postData = $db->getData($tbl, "*", "status=1 && $con", $od, $s, $e);
$data = array();
if ($postData != '0') {
    foreach ($postData as $val) {
        $myImg = $val[5];
        $myImg = explode(" ", $myImg);
        $data[] = array(
            "id" => $val[0],
            "name" => $val[1],
            "price" => $val[2],
            "img" => $myImg[0],
            "total"=> $rowCount
        );
    }
}
echo json_encode($data);
