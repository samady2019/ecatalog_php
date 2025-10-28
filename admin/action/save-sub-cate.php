<?php
    include('db/db.php');
    $db= new Db;
    $name = trim($_POST['txt-name']);
    $name =$db->realStr($name);
    $cateId = $_POST['txt-cateId'];
    $od = $_POST['txt-od'];
    $name_link = 'namd_link';
    $status = $_POST['txt-status'];
    $img = $_POST['txt-photo'];
    $editId = $_POST['txt-edit-id'];
    $msg['edit'] = false;
    //Check Duplicate Value
    if(($db->dplData("tbl_sub_cate","name","name = '$name' && id != '$editId'"))==true){
        $msg['dpl'] = true;
    }else{
        if($editId==0){
            $db->saveData("tbl_sub_cate","null,'$cateId','$name','$img','$od','$name_link','$status'");
            $msg['id'] = $db->lastId;
        }else{
            $db->updData("tbl_sub_cate","cate_id='$cateId',name='$name',img='$img',od='$od'
            ,name_link='$name_link',status='$status'","id = '$editId'");
            $msg['edit']=true;
        }
        $msg['dpl'] = false;
    } 
    echo json_encode($msg);
?> 