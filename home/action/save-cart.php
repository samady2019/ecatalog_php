<?php
    include('../../admin/action/db/db.php');
    $db= new Db;
    // $pid = $_POST['pid'];
    // $pname = $_POST['pname'];
    // $pprice = $_POST['pprice'];
    // $pimage = $_POST['pimage'];
    // $pqty = $_POST['pqty'];
    // $total_price = $pprice * $pqty;
    // $db->saveData("cart","$pid,'$pname','$pprice','$pimage','$pqty','$total_price'");
    $db->saveData("cart","'2','samady','120','123.jpg','5','150'");
    // $msg['id'] = $db->lastId;
    // echo json_encode($msg);
?> 