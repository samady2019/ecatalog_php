<?php
include('db/db.php');
$db = new Db;
$name = trim($_POST['txt-name']);
$name = $db->realStr($name);
$price = $_POST['txt-price'];
$dis = $_POST['txt-dis'];
$price_dis = $_POST['txt-price-dis'];
$slide = $_POST['txt-slide'];
$cate = $_POST['txt-cate'];
$subCate = $_POST['txt-subCate'];
$des = trim($_POST['txt-des']);
$des = $db->realStr($des);
$uid = '000';
$click = '0';
$od = $_POST['txt-od'];
$name_link = 'namd_link';
$status = $_POST['txt-status'];
$img = $_POST['txt-photo'];
$list_img = '';
foreach ($img as $photo) {
    if ($photo != '') {
        $list_img .= $photo . " ";
    }
}
$list_img = trim($list_img);
$editId = $_POST['txt-edit-id'];
$msg['img'] = $list_img;
$msg['edit'] = false;
//Check Duplicate Value
if (($db->dplData("tbl_product", "name", "name = '$name' && id != '$editId'")) == true) {
    $msg['dpl'] = true;
} else {
    if ($editId == 0) {
        $db->saveData("tbl_product", "null,'$name','$price','$dis','$price_dis',
            '$list_img','$slide','$cate','$subCate','$od','$name_link','$uid','$des','$click','$status'");
        $msg['id'] = $db->lastId;
    } else {
        $db->updData("tbl_product", "name='$name',price='$price',dis='$dis',price_dis='$price_dis',
            img='$list_img',slide_id='$slide',cate_id='$cate',sub_id='$subCate',od='$od',name_link='$name_link',status='$status'", "id = '$editId'");
        $msg['edit'] = true;
    }
    $msg['dpl'] = false;
}
echo json_encode($msg);
