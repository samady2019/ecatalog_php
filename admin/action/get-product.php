<?php
include('db/db.php');
$db = new Db;
$s = $_POST['s'];
$e = $_POST['e'];
$searchOpt = $_POST['searchOpt'];
$tbl = "tbl_product INNER JOIN tbl_category ON tbl_product.cate_id = tbl_category.id 
    INNER JOIN tbl_sub_cate ON tbl_product.sub_id = tbl_sub_cate.id INNER JOIN tbl_slide ON tbl_product.slide_id = tbl_slide.id";
$fld = "tbl_product.*,tbl_category.name,tbl_sub_cate.name,tbl_slide.name";
$conCount = "tbl_product.id>0";
$od = "tbl_product.id DESC";
if ($searchOpt == 0) {
    $postData = $db->getData($tbl, $fld, $conCount, $od, $s, $e);
} else {
    $searchText = $_POST['searchText'];
    $searchFld = explode(" ", $_POST['searchFld']);
    $tblVal = $searchFld[2];
    if ($tblVal == 1) {
        $tblName = "tbl_product";
    } else if ($tblVal == 2) {
        $tblName = "tbl_slide";
    } else if ($tblVal == 3) {
        $tblName = "tbl_category";
    } else if ($tblVal == 4) {
        $tblName = "tbl_sub_cate";
    }
    if ($searchFld[1] == 0) {
        $con = "" . $tblName . "." . $searchFld[0] . " = '$searchText'";
        $postData = $db->getData($tbl, $fld, $con, $od, $s, $e);
        $conCount = "" . $tblName . "." . $searchFld[0] . " = '$searchText'";
    } else {
        $con = "" . $tblName . "." . $searchFld[0] . " LIKE '%$searchText%'";
        $postData = $db->getData($tbl, $fld, $con, $od, $s, $e);
        $conCount = "" . $tblName . "." . $searchFld[0] . " LIKE '%$searchText%'";
    }
}
$rowCount = $db->countData($tbl, $conCount);
$data = array();
if ($postData != '0') {
    foreach ($postData as $row) {
        $data[] = array(
            "id" => $row[0],
            "name" => $row[1],
            "price" => $row[2],
            "dis" => $row[3],
            "price_dis" => $row[4],
            "img" => $row[5],
            "slide_id" => $row[6],
            "cate_id" => $row[7],
            "sub_id" => $row[8],
            "slide_name" => $row[17],
            "cate_name" => $row[15],
            "sub_name" => $row[16],
            "od" => $row[9],
            "name_link" => $row[10],
            "uid" => $row[11],
            "des" => $row[12],
            "click" => $row[13],
            "status" => $row[14],
            "total" => $rowCount
        );
    }
}
echo json_encode($data);
