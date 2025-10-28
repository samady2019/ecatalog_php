<input type="text" hidden id="txt-total-data" value="<?php echo $totalData; ?>">
<div class="container category-content">
    <div class="row">
        <div class="col-xl-3 left-menu p-0">
            <ul>
                <?php
                $postData = $db->getData("tbl_sub_cate", "id,name", "status=1 && cate_id=$cate_id", "od DESC", "0", "15");
                if ($postData != '0') {
                    foreach ($postData as $row) {
                ?>
                        <li data-id=<?php echo $row[0] ?>><a href="#"><?php echo $row[1] ?></a></li>
                <?php
                    }
                }
                ?>
            </ul>
        </div>
        <div class="col-xl-9 filter">
            <div class="row">
                <div class="col-xl-12 filter" id="cate-data">
                    <div class="filter-box">
                        <select name="" id="">
                            <option value="0">--Short By--</option>
                            <option value="id DESC">New Product</option>
                            <option value="price">Low Price</option>
                            <option value="price DESC">Hight Price</option>
                            <option value="dis">Low Discount</option>
                            <option value="dis DESC">Hight Discount</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="btn-show"><i class="fa-solid fa-angles-right"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>