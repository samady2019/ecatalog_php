<div class='frm'>
    <div class='header'>
        <p></p>
        <div class='btn-close-frm'>
            <i class='fas fa-times'></i>
        </div>
    </div>
    <form class='upl'>
        <div class='body'>
            <input type="hidden" name="txt-edit-id" id="txt-edit-id" value="0">
            <label for="">ID</label>
            <input type="text" name="txt-id" id="txt-id" class='frm-control' readonly>
            <label for="">Name</label>
            <input type="text" name="txt-name" id="txt-name" class='frm-control'>
            <label for="">OD</label>
            <input type="text" name="txt-od" id="txt-od" class='frm-control'>
            <label for="">Status</label>
            <select name="txt-status" id="txt-status" class='frm-control'>
                <option value="1">1</option>
                <option value="2">2</option>
            </select>
            <label for="">Photo</label>
            <div class='img-box'>
                <div id="removePic"><i class="fa-solid fa-xmark"></i></div>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo" id="txt-photo">
            </div>
        </div>
        <div class='footer'>
            <div class='btn-post'>
                <i class='fas fa-save'></i> Save
            </div>
        </div>
    </form>
</div>