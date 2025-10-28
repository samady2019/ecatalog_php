<?php
include 'admin/action/db/db.php';
$db = new Db();
include '_config_inc.php';
$BASE_URL = BASE_URL;
$BASE_PATH = BASE_PATH;
$cate_id = 0;
if (isset($_GET['cate'])) {
    $cate_id = $_GET['cate'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samady Market</title>
    <link rel="stylesheet" href="<?php echo $BASE_URL; ?>home/css/style.css">
    <link rel="stylesheet" href="<?php echo $BASE_URL; ?>home/css/swiper.css">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap-grid.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>

<body>
<a href="https://t.me/Samady168" target="_blank"><button id="btnTelegram"><i class="fa-brands fa-telegram"></i></button></a>
    <button id="topBtn"><i class="fa-solid fa-arrow-up"></i></button>
    <!-- bar1 logo -->
    <div class="container-fulid bar1">
        <div class="row">
            <div class="col-xl-12 col-lg-12 logo">
                <img src="home/img/logo.png" alt="">
            </div>
        </div>
    </div>
    <?php
    $con = 0;
    include $BASE_PATH . 'home/file/menu.php';
    ?>
    <div class="container">
    <div class="row tbl-cart m-0">
        <div class="col-xl-10 ">
            <table class="tblData">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                    <th>Clear cart</th>
                </tr>
                <?php
                $postData = $db->getData(
                    'cart',
                    'id,product_image,product_name,product_price,qty,total_price',
                    'id>0',
                    'id ASC',
                    0,
                    100
                );
                if ($postData != '0') {
                    foreach ($postData as $row) { ?>
                <tr>
                    <td><?php echo $row[0]; ?></td>
                    <td><?php echo $row[1]; ?></td>
                    <td><?php echo $row[2]; ?></td>
                    <td><?php echo $row[3]; ?></td>
                    <td><?php echo $row[4]; ?></td>
                    <td><?php echo $row[5]; ?></td>
                    <td><a class="btnRemoveCart"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
                            <?php }
                }
                ?>
            </table>
        </div>
    </div>
</div>
    <?php include $BASE_PATH . 'home/file/footer.php'; ?>
    <input type="text" hidden id="txt-con" value="<?php echo $con; ?>">

</body>

</html>

