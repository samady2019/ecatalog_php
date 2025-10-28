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
    <link rel="shortcut icon" type="x-icon" href="<?php echo $BASE_URL; ?>home/img/logo.png">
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
                <img src="<?php echo $BASE_URL ?>home/img/logo.png" alt="">
            </div>
        </div>
    </div>
    <?php
    $con = 0;
    include $BASE_PATH . 'home/file/menu.php';
    if ($cate_id > 0) {
        $con = $cate_id;
        $totalData = $db->countData('tbl_product', "cate_id = $cate_id");
        include $BASE_PATH . 'home/file/category-content.php';
    } else {
        include $BASE_PATH . 'home/file/slide.php';
        include $BASE_PATH . 'home/file/home-title.php';
    }
    include $BASE_PATH . 'home/file/footer.php';
    ?>
    <input type="text" hidden id="txt-con" value="<?php echo $con; ?>">
</body>

</html>
<script>
    $(document).ready(function() {
        var body = $('body');
        var tblData = $('.tblData');
        var frmImg = `<div class="frmImg">
        <div class="box">
            <div class="slideImg-box">
                <div class="big-screen">
                <img src="" alt="">
                </div>
                <div class="box1">
                    <div class="img-Box">
                        
                    </div>
                </div>
            </div>
            <div class='textBox'>
                <div class='box1'>
                        <h1><span>Product Name:</span> MSI</h1>
                        <h2><span>Price:</span> MSI</h2>
                        <p><span>Decription:</span> MSI</p>
                </div>
                <div class='box2'>
                    <div class='qty-cart'>
                        <input type="number" class="qty" value="1">
                    </div>
                    <div class='add-cart-2' data-pro_id="467"><i class='fas fa-cart-plus'></i> ADD CART</div>
                </div>
            </div>
        </div>`;
        var closePopup = "<div class='closePopup'>X</div>";
        var popup = "<div class='popup'>" + frmImg + "" + closePopup + "</div>";
        var loading = "<div class='loading'></div>";

        var dataBox = $('.data');
        var con = $('#txt-con');
        var od = "id DESC";
        var myCon;
        var s = 0;
        var e = 3;
        var totalData = $('#txt-total-data');
        //topBtn
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('#topBtn').fadeIn();
            } else {
                $('#topBtn').fadeOut();
            }
        });
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('#btnTelegram').fadeIn();
            } else {
                $('#btnTelegram').fadeOut();
            }
        });
        $('#topBtn').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 600);
        });
        //Con get Data
        if (con.val() == '0') {
            get_data();
        } else {
            myCon = "cate_id = " + con.val() + "";
            get_pro_by_cate();
        }
        //get data_data();
        function get_data() {
            $.ajax({
                url: 'home/action/get_data.php',
                type: 'POST',
                data: '',
                // contentType: false,
                cache: false,
                // processData: false,
                dataType: "json",
                beforeSend: function() {
                    // imgBox.append(loading);
                },
                success: function(data) {
                    // alert(data.length);
                    txt = '';
                    for (i = 0; i < data.length; i++) {
                        var itemBox = `
                        <div class="col-xl-12 home-title pl-0">
                            <a class="title" href="#">${data[i]['name']}</a>
                            <div class="showAll"><a href="index.php?cate=${data[i]['id']}">Show All</a></div>
                        </div>`;
                        txt2 = '';
                        for (x = 0; x < data[i]['product'].length; x++) {
                            var itemBox2 = ` 
                            <div class="col-xl-3 box-item">
                            <input type="hidden" class="pid" value="${data[i]['id']}">
                                <input type="hidden" class="pname" value="${data[i]['name']}">
                                <input type="hidden" class="pprice " value="${data[i]['price']}">
                                <input type="hidden" class="pimage " value="${data[i]['img']}">
                                
                                <div class="main-item"">
                                <div class="img-box">
                                    <img src="admin/img/${data[i]['product'][x]['img']}" alt="">
                                    <div class="status">InStoke</div>
                                    <div class="view-box">
                                        <ul>
                                            <li><a><i class="fa-brands fa-facebook"></i></a></li>
                                            <li class = "btn-view" data-id=${data[i]['product'][x]['id']}><a><i class="fa-solid fa-magnifying-glass"></i></a></li>
                                            <li class = "btn-cart" data-id=${data[i]['product'][x]['id']}><a><i class="fa-solid fa-cart-arrow-down"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="text-box">
                                    <h3>${data[i]['product'][x]['name']}</h3>
                                    <p>${data[i]['product'][x]['price']}$ USD</p>
                                </div>
                                </div>
                            </div>
                            `;
                            txt2 += itemBox2;
                        }
                        txt += itemBox + txt2;
                    }
                    dataBox.html(txt);

                }
            }); //ajax
        }
        //get product by category
        var myData = $('#cate-data');

        function get_pro_by_cate(action) {
            $.ajax({
                url: 'home/action/get_pro_by_cate.php',
                type: 'POST',
                data: {
                    'con': myCon,
                    'od': od,
                    's': s,
                    'e': e,
                },
                cache: false,
                dataType: "json",
                beforeSend: function() {
                    // body.append(loading);
                },
                success: function(data) {
                    txt = '';
                    for (i = 0; i < data.length; i++) {
                        var itemBox = `
                        <div class="col-xl-4 box-item">
                                <input type="hidden" class="pid" value="${data[i]['id']}">
                                <input type="hidden" class="pname" value="${data[i]['name']}">
                                <input type="hidden" class="pprice " value="${data[i]['price']}">
                                <input type="hidden" class="pimage " value="${data[i]['img']}">

                                <div class="main-item">
                                <div class="img-box">
                                    <img src="admin/img/${data[i]['img']}" alt="">
                                    <div class="status">InStoke</div>
                                    <div class="view-box">
                                        <ul>
                                            <li><a><i class="fa-brands fa-facebook"></i></a></li>
                                            <li class = "btn-view" data-id=${data[i]['id']}><a><i class="fa-solid fa-magnifying-glass"></i></a></li>
                                            <li class = "btn-cart" data-id=${data[i]['id']}><a><i class="fa-solid fa-cart-arrow-down"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="text-box">
                                    <h3>${data[i]['name']}</h3>
                                    <p>${data[i]['price']}$ USD</p>
                                </div>
                                </div>
                            </div>`;
                        txt += itemBox;
                    }
                    if (action == 0) {
                        myData.parent().find('.box-item').remove();
                        totalData.val(Math.ceil(data[0]['total']));
                        $('.btn-show').show();
                    }
                    myData.parent().append(txt);
                    totalData.val(totalData.val() - e);
                    if (totalData.val() <= 0) {
                        $('.btn-show').hide();
                    }
                }
            });
        }
        //left menu
        $('.left-menu').on('click', 'ul li', function() {
            s = 0;
            var eThis = $(this);
            var sub_id = eThis.data('id');
            // alert(sub_id);
            myCon = "sub_id = " + sub_id + "";
            $('.left-menu ul li.left-menu-active').removeClass('left-menu-active');
            eThis.addClass('left-menu-active');
            get_pro_by_cate(0);
        });
        //filter Products
        $('.filter-box').on('change', 'select', function() {
            s = 0;
            var eThis = $(this);
            od = eThis.val();
            // alert(od);
            if (od == 0) {
                return;
            }
            // alert(od);
            get_pro_by_cate(0);
        });
        //btn More
        $('.btn-show').click(function() {
            // alert('samady');
            s += e;
            get_pro_by_cate();
        });
        //quick view
        $('body').on('click', '.btn-view', function() {
            var eThis = $(this);
            var pro_id = eThis.data('id');
            $.ajax({
                url: 'home/action/get_product_detail.php',
                type: 'POST',
                data: {
                    'pro_id': pro_id,
                },
                // contentType: false,
                cache: false,
                // processData: false,
                dataType: "json",
                beforeSend: function() {
                    // imgBox.append(loading);
                },
                success: function(data) {
                    // img1 = (data.img);
                    body.find('.popup .frmImg .textBox .box1 h1').html(data.name);
                    body.find('.popup .frmImg .textBox .box1 h2').html(data.price);
                    body.find('.popup .frmImg .textBox .box1 p').html(data.des);
                    var myImg = data.img.split(" ");
                    body.find('.popup .frmImg .slideImg-box .big-screen img').attr("src", "admin/img/" + myImg[0] + "");
                    imgSlide = "";
                    for (i in myImg) {
                        imgSlide += "<div class='img-Box'><img src='admin/img/" + myImg[i] + "'></div>";
                    }
                    // alert(imgSlide);
                    body.find('.frmImg .box .slideImg-box .box1 .img-Box').append(imgSlide);
                    $('body').find('.frmImg .box .img-Box > img').eq(0).addClass('active-img-box');
                    $('body').find('.frmImg').on('click', '.box .img-Box > img', function() {
                        $('.box .img-Box > img.active-img-box').removeClass('active-img-box');
                        $(this).addClass('active-img-box');
                        var $smallImg = $(this).attr("src");
                        $('.frmImg').find('.big-screen > img').attr('src', $smallImg);
                    });
                }
            }); //ajax
            body.append(popup);
        });
        //btn-cart
        $('body').on('click', '.btn-cart', function() {
            var eThis = $(this);
            // var pro_id = eThis.data('id');
            // var Parent = eThis.parents(".box-item");
            // var pid = Parent.find(".pid").val();
            // var pname = Parent.find(".pname").val();
            // var pprice = Parent.find(".pprice").val();
            // var pimage = Parent.find(".pimage").val();
            // alert(pimage);
            $.ajax({
                url: 'home/action/save-cart.php',
                type: 'POST',
                data: {
                    'pid': pid,
                    'pname': pname,
                    'pprice': pprice,
                    'pqty': pqty,
                    'pimage': pimage,
                },
                // contentType : false,
                cache: false,
                // processData : false,
                // dataType : "json",
                beforeSend: function() {},
                success: function(data) {
                    alert(pname);
                    alert('samady');
                    window.scrollTo(0, 0);
                }
            });
        });
        //Close popup
        body.on('click', '.closePopup', function() {
            $('.popup').remove();
        });
        body.on('click', '.menu-bar .cart', function() {
            alert('samady');
        });
    });
</script>