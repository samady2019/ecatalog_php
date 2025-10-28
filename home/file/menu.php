<div class="container-fluid menu-bar p-0">
        <div class="row">
            <div class="col-xl-12 col-lg-12 menu ">
                <ul>
                    <li>
                    <?php
                    $active = '';
                    if ($cate_id == 0) {
                        $active = 'active';
                    }
                    ?>
                        <a href="<?php echo $BASE_URL; ?>" class="<?php echo $active; ?>">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <?php
                    $postData = $db->getData(
                        'tbl_category',
                        'id,name',
                        'status=1',
                        'id ASC',
                        0,
                        100
                    );
                    if ($postData != '0') {
                        foreach ($postData as $row) {
                            if ($row[0] == $cate_id) {
                                $active = 'active';
                            } else {
                                $active = '';
                            } ?>
                            <li>
                                <a class="<?php echo $active; ?>" href="index.php?cate=<?php echo $row[0]; ?>"><?php echo $row[1]; ?></a>
                            </li>
                    <?php
                        }
                    }
                    ?>
                    <li>
                    <div class="search_box">
                        <input type="text" class="input" placeholder="search...">
                        <div class="btn">
                            <p>Search</p>
                        </div>
                    </div>
                    </li>
                    <li>
                        <?php $rowCount = $db->countData('cart', 'id>0'); ?>
                        <a href="tbl-cart.php" class="cart">
                            <div class="num-cart">
                            <i class="fa-solid fa-cart-flatbed"></i>
                            <div id="num_cart"><?php echo $rowCount; ?></div></div>
                            </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>