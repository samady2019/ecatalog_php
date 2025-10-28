<div class="container category-content">
    <div class="row">
        <div class="col-xl-4 left-menu">
            <ul>
            <?php
                    $postData = $db->getData("tbl_sub_cate", "*", "status=1 && cate_id=$cate_id", "od DESC", "0", "15");
                    if ($postData != '0') {
                        foreach ($postData as $row) {
                    ?>
                        <li><a href=""><?php echo $row[2] ?></a></li>
                    <?php
                        }
                    }
                    ?>
            </ul>
        </div>
        <div class="col-xl-8 filter">
            <div class="row">
                <div class="col-xl-12 filter">
                    <div class="filter-box">
                        <select name="" id="">
                            <option value="0">--Short By--</option>
                            <option value="1">Low Product</option>
                            <option value="2">Mediam Product</option>
                            <option value="3">Hight Product</option>
                        </select>
                    </div>
                </div>
                <?php
                $postData2 = $db->getData("tbl_product", "*", "status=1 && cate_id = $cate_id", "od DESC", "0", "15");
                if ($postData2 != '0') {
                    foreach ($postData2 as $row2) {
                        $myImg = trim($row2[5]);
                        $myImg = explode(" ", $myImg);
                ?>
                        <div class="col-xl-4 box-item">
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
            </div>
        </div>
    </div>
</div>