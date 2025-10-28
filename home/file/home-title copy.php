<div class="container">
    <div class="row">
        <?php
        $postData = $db->getData("tbl_category",   "id,name", "status=1", "od DESC", "0", "15");
        if ($postData != '0') {
            foreach ($postData as $row) {
        ?>
                <div class="col-xl-12 home-title pl-0">
                    <a href="#"><?php echo $row[1] ?></a>
                </div>
                <?php
                $postData2 = $db->getData("tbl_product","*", "status=1 && cate_id = $row[0]", "od DESC", "0", "15");
                if ($postData2 != '0') {
                    foreach ($postData2 as $row2) {
                        $myImg = trim($row2[5]);
                        $myImg = explode(" ", $myImg);
                ?>
                        <div class="col-xl-3 box-item">
                            <div class="img-box">
                                <img src="admin/img/<?php echo $myImg[0] ?>" alt="">
                                <div class="status">InStoke</div>
                                <div class="view-box">
                                    <ul>
                                        <li><a href=""><i class="fa-brands fa-facebook"></i></a></li>
                                        <li><a href=""><i class="fa-solid fa-magnifying-glass"></i></a></li>
                                        <li><a href=""><i class="fa-solid fa-cart-arrow-down"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-box">
                                <h3><?php echo $row2[1] ?></h3>
                                <p><?php echo $row2[2] ?>$ USD</p>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
        <?php
            }
        }
        ?>
    </div>
</div>