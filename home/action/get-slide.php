<?php
include '../../admin/action/db/db.php';
$db = new Db();
$s = $_POST['s'];
$e = $_POST['e'];
$searchOpt = $_POST['searchOpt'];
$tbl = 'tbl_slide';
$conCount = 'id>0';
if ($searchOpt == 0) {
    $postData = $db->getData($tbl, '*', 'id>0', 'id DESC', $s, $e);
} else {
    $searchText = $_POST['searchText'];
    $searchFld = explode(' ', $_POST['searchFld']);
    if ($searchFld[1] == 0) {
        $postData = $db->getData(
            $tbl,
            '*',
            '' . $searchFld[0] . " = '$searchText'",
            'id DESC',
            $s,
            $e
        );
        $conCount = '' . $searchFld[0] . " = '$searchText'";
    } else {
        $postData = $db->getData(
            $tbl,
            '*',
            '' . $searchFld[0] . " LIKE '%$searchText%'",
            'id DESC',
            $s,
            $e
        );
        $conCount = '' . $searchFld[0] . " LIKE '%$searchText%'";
    }
}
$rowCount = $db->countData($tbl, $conCount);
$data = [];
if ($postData != '0') {
    foreach ($postData as $row) {
        $data[] = [
            'id' => $row[0],
            'name' => $row[1],
            'img' => $row[2],
            'od' => $row[3],
            'status' => $row[5],
            'total' => $rowCount,
        ];
    }
}
echo json_encode($data);
?>
