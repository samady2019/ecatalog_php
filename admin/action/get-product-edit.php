<?php
    $cn = new mysqli("localhost","root","","db_samady_shop");
    $cn->set_charset("utf8");
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_product WHERE id=$id";
    $rs = $cn->query($sql);
    $row = $rs->fetch_array();
    $data['name']=$row[1];
    $data['slide_id']=$row[6];
    $data['cate_id']=$row[7];
    $data['sub_id']=$row[8];
    $data['price']=$row[2];
    $data['dis']=$row[3];
    $data['price_dis']=$row[4];
    $data['od']=$row[9];
    $data['des']=$row[12];
    $data['status']=$row[14];
    $data['img']=$row[5];
    echo json_encode($data);
?>