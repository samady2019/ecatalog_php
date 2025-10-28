<div class="container">
    <div class="row">
        <div class="col-xl-8 slide-box">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <?php
                    $postData = $db->getData("tbl_slide", "*", "status=1", "od", "0", "6");
                    if ($postData != '0') {
                        foreach ($postData as $row) {
                    ?>
                            <div class="swiper-slide">
                                <img src="admin/img/<?php echo $row[2] ?>" alt="">
                                <a href="" class="shop-btn"><?php echo $row[1] ?></a>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
                <div class="swiper-button-next"><i class="fa-solid fa-caret-right"></i></div>
                <div class="swiper-button-prev"><i class="fa-solid fa-caret-left"></i></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
        <div class="col-xl-4 slide-box p-0">
            <?php
            $postData = $db->getData("tbl_slide", "*", "status=1", "od", "4", "2");
            if ($postData != '0') {
                foreach ($postData as $row) {
            ?>
                    <div class="box2">
                        <img src="admin/img/<?php echo $row[2] ?>" alt="">
                        <a href="" class="shop-btn"><?php echo $row[1] ?></a>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</div>
<script>
    var swiper = new Swiper(".mySwiper", {
        spaceBetween: 30,
        centeredSlides: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: false,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>