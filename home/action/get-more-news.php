<?php
     include('../../admin/action/db/db.php');
     $db = new Db;
     $s = $_POST['s'];//0
     $e = $_POST['e'];//3
     $mid = $_POST['mid'];

     $tbl = "tbl_news";
     $fld = "id,datepost,title,detail,img,mid,name_link";
     $con = "status=1";
     $od = "od DESC";
     if($mid > 0 ){
        $con = "mid=$mid  && status=1 ";
     }
     $postData = $db->getData($tbl,$fld,$con,$od,$s,$e);
     $data = array();
     if($postData != '0'){
        foreach($postData as $row){
            $newDate = date("d-m-Y",strtotime($row[1]));
            $newTime = date("H:iA",strtotime($row[1]));
            $data[]=array(
                "id"=>$row[0],
                "datepost"=>$db->get_post_date($newTime,$newDate),
                "title"=>$row[2],
                "detail"=>mb_substr(strip_tags($row[3]),0,200,'utf8'),
                "img"=>$row[4],
                "mid"=>$row[5],
                "name_link"=>$row[6]
            );
        }
     }
     echo json_encode($data);
?>