<?php
include('../../admin/action/db/db.php');
$db = new Db;
$pro_id = $_POST['pro_id'];
$post_data = $db->getCurrentData("tbl_product", "*", "id=$pro_id");
$data['id'] = $post_data[0];
$data['name'] = $post_data[1];
$data['price'] = "USD $" . number_format($post_data[2], 2);
$data['des'] = $post_data[12];
$data['img'] = trim($post_data[5]);
echo json_encode($data);
