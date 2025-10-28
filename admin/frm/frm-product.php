<?php
include '../action/db/db.php';
$db = new Db();
?>
<div class='frm frm-product' style="width:80%;">
    <div class='header'>
        <p>News</p>
        <div class='btn-close-frm'>
            <i class='fas fa-times'></i>
        </div>
    </div>
    <form class='upl'>
    <div class='body'>
        <input type="hidden" name="txt-edit-id" id="txt-edit-id" value="0">
        <div style="width:30%; float:left;">
            <label for="">ID</label>
            <input type="text" name="txt-id" id="txt-id" class='frm-control'>
            <label for="">Slide</label>
            <select name="txt-slide" id="txt-slide" class='frm-control'>
                <option value="0">Select Field Menu</option>
                <?php
                $postData = $db->getData(
                    'tbl_slide',
                    'id,name',
                    'status=1',
                    'id ASC',
                    0,
                    100
                );
                if ($postData != '0') {
                    foreach ($postData as $row) { ?>
                                <option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
                            <?php }
                }
                ?>
            </select>
            <label for="">category</label>
            <select name="txt-cate" id="txt-cate" class='frm-control'>
                <option value="0">Select Field Menu</option>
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
                    foreach ($postData as $row) { ?>
                                <option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
                            <?php }
                }
                ?>
            </select>
            <label for="">Sub Category</label>
            <select name="txt-subCate" id="txt-subCate" class='frm-control'>
            </select>
            <label for="">OD</label>
            <input type="text" name="txt-od" id="txt-od" class='frm-control'>
            <label for="">Status</label>
            <select name="txt-status" id="txt-status" class='frm-control'>
                <option value="1">1</option>
                <option value="2">2</option>
            </select>
            <label for="">Name</label>
            <input type="text" name="txt-name" id="txt-name" class='frm-control'>
            <div style="width:30%; float:left;">
                <label for="">Price</label>
                <input type="text" name="txt-price" id="txt-price" class='frm-control'>
            </div>
            <div style="width:30%; float:left; margin-left:5%; margin-right:5%">
                <label for="">discount</label>
                <input type="text" name="txt-dis" id="txt-dis" class='frm-control'>
            </div>
            <div style="width:30%; float:left;">
                <label for="">Price Total</label>
                <input type="text" name="txt-price-dis" id="txt-price-dis" class='frm-control'>
            </div>
            
        </div>
        <div style="width:68%; margin-left:2%;float:left;">
            
            <label for="">Description</label>
            <textarea name="txt-des" id="txt-des" class='frm-control'></textarea> 
            <label for="">Photo</label>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
        </div>
    </div>
    <div class='footer'>
    <div class='btn-addPic'>
    <input type="file" name="txt-file" class="txt-file"  id="txt-file">
        </div>
        <div class='btn-post'>
            <i class='fas fa-save'></i> Save
        </div>
    </div>
    </form>
</div>