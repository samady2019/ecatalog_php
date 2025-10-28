<?php
    include('db/db.php');
    $db= new Db;
    $s = $_POST['s'];
    $e = $_POST['e'];
    $searchOpt = $_POST['searchOpt'];
    $tbl = "tbl_sub_cate INNER JOIN tbl_category ON tbl_sub_cate.cate_id=tbl_category.id";
    $fld = "tbl_sub_cate.*,tbl_category.name";
    $conCount = "tbl_sub_cate.id>0";
    $od = "tbl_sub_cate.id DESC";
    if($searchOpt==0){
        $postData = $db->getData($tbl,$fld,$conCount,$od,$s,$e);
    }else{
        $searchText= $_POST['searchText'];
        $searchFld = explode(" ",$_POST['searchFld']);
        $tblVal = $searchFld[2];
        if($tblVal==1){
            $tblName = "tbl_sub_cate";
        }else if($tblVal==2){
            $tblName = "tbl_category";
        }
        if($searchFld[1]==0){
            $con = "".$tblName.".".$searchFld[0]." = '$searchText'";
            $postData = $db->getData($tbl,$fld,$con,$od,$s,$e);
            $conCount = "".$tblName.".".$searchFld[0]." = '$searchText'";
        }else{
            $con = "".$tblName.".".$searchFld[0]." LIKE '%$searchText%'";
            $postData = $db->getData($tbl,$fld,$con,$od,$s,$e);
            $conCount = "".$tblName.".".$searchFld[0]." LIKE '%$searchText%'";
        }
        
    }
    $rowCount = $db->countData($tbl,$conCount);
    $data = array();
    if($postData != '0'){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "cate_id" => $row[1],
                "cate_name" => $row[7],
                "name" => $row[2],
                "img" => $row[3],
                "od" => $row[4],
                "status" => $row[6],
                "total"=> $rowCount
            );
        }
    }
    echo json_encode($data);
?>