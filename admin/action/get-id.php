<?php
    $cn = new mysqli("localhost","root","","db_samady_shop");
    $id = 0;
    $tbl = array( "1"=>"tbl_slide", "2"=>"tbl_category","3"=>"tbl_sub_cate","4"=>"tbl_product" );
    $frm = $_POST['frm'];//2
    $sql = "SELECT id FROM ".$tbl[$frm]." ORDER BY id DESC";
    $rs = $cn->query($sql);
    if( $rs->num_rows>0 ){
        $row = $rs->fetch_array();
        $id = $row[0];
    }
    $msg['id']=$id;
    echo json_encode($msg);
?>