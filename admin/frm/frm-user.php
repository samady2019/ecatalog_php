<div class="frm">
    <div class="header">
        <p>User</p>
        <div class="btn-close-frm">
            <i class="fas fa-times"></i>
        </div>
    </div>
    <form class="upl">
        <div class="body">
            <input type="hidden" value="0"  class="txt-edit-id" id="txt-edit-id" name="txt-edit-id">
            <label for="">ID</label>
            <input type="text" name="txt-id" readonly id="txt-id" class="frm-control">
            <label for="">UserName</label>
            <input type="text" name="txt-name" id="txt-name" class="frm-control">
            <label for="">Email</label>
            <input type="text" name="txt-email" id="txt-email" class="frm-control">
            <label for="">Password</label>
            <input type="text" name="txt-pass" id="txt-pass" class="frm-control">
            <label for="">UserType</label>
            <select type="text" name='txt-u-type' id="txt-u-type" class="frm-control">
                <option value="0"></option>
                <option value="Client">Client</option>
                <option value="Admin">Admin</option>
            </select>
            <label for="">Status</label>
            <select type="text" name="txt-status" id="txt-status" class="frm-control">
                <option value="0"></option>
                <option value="1">1</option>
                <option value="2">2</option>
            </select>
            <label for="">Photo</label>
            <div class="img-box">
            <div id="removePic"><i class="fa-solid fa-xmark"></i></div>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo" id="txt-photo">
            </div>
        </div>
        <div class="footer">
            <div class="btn-post swalDefaultSuccess">
                <i class="fas fa-save" > </i> Save
            </div>
        </div>
    </form>
        
</div>