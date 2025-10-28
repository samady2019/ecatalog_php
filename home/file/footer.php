<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="main-footer">
                <div class="footer-col">
                    <h4>company</h4>
                    <ul>
                        <li><a href="#">about us</a></li>
                        <li><a href="#">our services</a></li>
                        <li><a href="#">privacy policy</a></li>
                        <li><a href="#">affiliate program</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>get help</h4>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">shipping</a></li>
                        <li><a href="#">returns</a></li>
                        <li><a href="#">order status</a></li>
                        <li><a href="#">payment options</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>online shop</h4>
                    <ul>
                        <?php
                        $postData = $db->getData("tbl_category", "id,name", "status=1", "id ASC", 0, 100);
                        if ($postData != '0') {
                            foreach ($postData as $row) {
                                if ($row[0] == $cate_id) {
                                    $active = 'active';
                                } else {
                                    $active = '';
                                }
                        ?>
                                <li>
                                    <a class="<?php echo $active; ?>" href="index.php?cate=<?php echo $row[0] ?>"><?php echo $row[1] ?></a>
                                </li>
                        <?php
                            }
                        }
                        ?>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>follow us</h4>
                    <div class="social-links">
                        <a href="https://www.facebook.com/look.samady.3" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://t.me/Samady168" target="_blank"><i class="fa-brands fa-telegram"></i></a>
                        <a href="mailto:loksamady168@gmail.com" target="_blank"><i class="fa-solid fa-envelope"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</footer>
<div class="container-fluid bar2">
    <div class="row">
        <div class="col-xl-12 footer2">
            <h1>© រក្សា​សិទ្ធិ​គ្រប់​យ៉ាង​ដោយ​ Samady ឆ្នាំ​២០២៣</h1>
            <!-- <span>បំរាម៖ រាល់ការចែកចាយ​វីដេអូ ដោយគ្មានការអនុញ្ញាតិ​ ត្រូវទទួលទោសត្រូវចំពោះមុខច្បាប់។</span> -->
        </div>
    </div>
</div>