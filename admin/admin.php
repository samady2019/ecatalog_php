<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="icon/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="js/tinymce/js/tinymce/tinymce.min.js"></script>
    <script src="js/jquery-3.2.1.min.js"></script>
</head>
<script>
    var uid = <?php echo $uid; ?>
</script>

<body>
    <!-- bar1 header -->
    <div class='bar1'>
        <div class='btn-menu'></div>
        <div class='h-title'>
            Samady
        </div>
        <div class='h-user'>
            <ul>
                <li>
                    <a href="">Samady</a>
                </li>
                <li>
                    <a href="action/logout.php">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- end bar1 header -->
    <!-- left-menu -->
    <?php include 'frm/frm-left-menu.php'; ?>
    <!-- end left-menu -->
    <!-- container -->
    <div class='container'>
        <div class='bar2'>
            <ul>
                <li class='btn btn-add' id='btn-add'>
                    <i class='fas fa-plus'></i> Add
                </li>
            </ul>
            <ul>
                <li class='search-box'>
                    <input type="text" name="" id="txt-search-text">
                    <select name="" id="txt-search-field">

                    </select>
                    <div class='btnSearch'>
                        <i class='fas fa-search'></i>
                    </div>
                </li>
            </ul>
            <ul>

                <select name="txtLimit" id="txtLimit" class='btn'>
                    <!-- <option value="2">2</option> -->
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="100">100</option>
                </select>

                <li class='btn btn2' id='btnBack'>
                    <i class="fa-solid fa-angle-left"></i>
                </li>
                <li class='btn'>
                    <span id="curPage">1</span> / <span id='totalPage'></span> of <span id='totalData'>0</span>
                </li>
                <li class='btn btn2' id="btnNext">
                    <i class="fa-solid fa-angle-right"></i>
                </li>
            </ul>

        </div>
        <table class='tblData' id="myTable">
        </table>
    </div>
    <!-- end container -->
</body>
<script>
    $(document).ready(function() {
        var body = $('body');
        var popup = "<div class='popup'></div>";
        var loading = "<div class='loading'></div>";
        var frmOpt;
        var frm = {
            "1": "frm-slide.php",
            "2": "frm-category.php",
            "3": "frm-sub-cate.php",
            "4": "frm-product.php",
            "5": "frm-user.php"
        };
        var tblData = $('.tblData');
        var waiting = `
                    <div class="waiting">
                        <h1>
                            <i class="fa fa-spinner fa-spin"></i> Loading...
                        </h1>
                    </div>
                    `;
        var btnEdit = `<a class="btnEdit"><i class="fas fa-edit"></i> Edit</a>`;
        var trInd;
        var s = 0;
        var e = $('#txtLimit').val();
        var curPage = $('#curPage');
        var totalPage = $('#totalPage');
        var totalData = $('#totalData');
        var searchField = [{},
            {
                "id 0": "ID",
                "name 1": "Name",
                "status 0": "Status"
            },
            {
                "id 0": "ID",
                "name 1": "Name",
                "status 0": "Status"
            },
            {
                "id 0 1": "ID",
                "name 1 2": "CateName",
                "name 1 1": "Name",
                "status 0 1": "Status"
            },
            {
                "id 0 1": "ID",
                "name 1 2": "Slide",
                "name 1 3": "Category",
                "name 1 4": "Sub-Category",
                "status 0 1": "Status",
                "des 1 1": "Decription"
            },
            {
                "id 0": "ID",
                "u_name 1": "UserName",
                "u_type 1": "Type",
                "status 0": "Status"
            },
        ]
        var searchOpt = 0;
        var searchText = $('#txt-search-text');
        var searchFld = $('#txt-search-field');
        var btnPermission = "<a class='btn-permission'><i class='fa-solid fa-user-gear'>&nbsp</i></a>";
        //fun get
        function get() {
            if (frmOpt == 1) {
                getSlide();
            } else if (frmOpt == 2) {
                getCategory();
            } else if (frmOpt == 3) {
                getSubCate();
            } else if (frmOpt == 4) {
                calleditor();
                getProduct();
            }
        }
        //add new
        $('#btn-add').click(function() {
            body.append(popup);
            $(".popup").load("frm/" + frm[frmOpt], function(responseTxt, statusTxt, xhr) {
                if (statusTxt == "success")
                    body.find('.frm p').text($('.bar1').find('.h-title').text());
                getAutoId();
                if(frmOpt ==4){
                    calleditor();
                }
                // alert("External content loaded successfully!");
                if (statusTxt == "error")
                    alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        });
        //Close Form
        body.on('click', '.frm .btn-close-frm', function() {
            $('.popup').remove();
        });
        //remove picture 
        body.on('click','.frm .img-box #removePic',function(){
            var eThis = $(this);
            var Parent = eThis.parents('.frm');
            var imgBox = Parent.find('.img-box');
            var photo = Parent.find('#txt-photo');
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            $.ajax({
                url: 'action/upl-img.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    imgBox.append(loading);
                },
                success: function(data) {
                    imgBox.css({
                        "background-image": "url('img/" +  + "')"
                    });
                    imgBox.find('.loading').remove();
                    photo.val("");
                }
            }); //ajax
        });
        //Add Image
        body.on('change','.frm .btn-addPic',function(){
            // alert('samady');
            var eThis = $(this);
            var Parent = eThis.parents('.frm');
            var imgBox = Parent.find('.img-box');
            var photo = Parent.find('#txt-photo');
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            $.ajax({
                url: '../admin/action/upl-img.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    imgBox.append(loading);
                },
                success: function(data) {
                    imgBox.css({
                        "background-image": "url('img/" + data.imgName + "')"
                    });
                    imgBox.find('.loading').remove();
                    photo.val(data.imgName);
                }
            }); //ajax
        });
        //Upload Image
        body.on('change', '.frm .img-box .txt-file', function() {
            // alert('yes');
            var eThis = $(this);
            var Parent = eThis.parents('.frm');
            var imgBox = Parent.find('.img-box');
            var photo = Parent.find('#txt-photo');
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            $.ajax({
                url: 'action/upl-img.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    imgBox.append(loading);
                },
                success: function(data) {
                    imgBox.css({
                        "background-image": "url('img/" + data.imgName + "')"
                    });
                    imgBox.find('.loading').remove();
                    photo.val(data.imgName);
                }
            }); //ajax
        });
        //upload photo to server img-box2
        body.on('change', '.frm .img-box2 .txt-file', function() {
            var eThis = $(this);
            var Parent = eThis.parent();
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            var imgBox = Parent.find('.img-box2');
            var photo = Parent.find('#txt-photo');
            // alert(photo.val());
            frm_data.append("file", eThis[0].files[0]);
            $.ajax({
                url: 'action/upl-img-3.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    body.append(popup);
                },
                success: function(data) {
                    photo.val(data.imgPath);
                    $('.popup').last().remove();
                    Parent.css({
                        "background-image": "url(img/" + data.imgPath + ")"
                    });
                }
            });
        });
        //left Menu
        $('.left-menu').on('click', '.sub-menu li', function() {
            searchOpt = 0;
            var eThis = $(this);
            s = 0;
            curPage.text(1);
            frmOpt = eThis.data('opt');
            $('.bar2').show();
            var title = eThis.find('a').text();
            $('.h-title').text(title);
            var txt = "<option value='0'>Select Field Name</option>";
            for (i in searchField[frmOpt]) {
                txt += ` <option value="${i}"> ${searchField[frmOpt][i]} </option> `;
            }
            $('#txt-search-field').html(txt);
            get();
        });
        //btn-post
        body.on('click', '.frm .btn-post', function() {
            var eThis = $(this);
            if (frmOpt == 1) {
                saveSlide(eThis);
            } else if (frmOpt == 2) {
                saveCategory(eThis);
            } else if (frmOpt == 3) {
                saveSubCate(eThis);
            } else if (frmOpt == 4) {
                saveProduct(eThis);
            }
        });
        //get autoID
        function getAutoId() {
            $.ajax({
                url: 'action/get-id.php',
                type: 'POST',
                data: {
                    'frm': frmOpt
                },
                // contentType : false,
                cache: false,
                // processData : false,
                dataType: "json",
                beforeSend: function() {},
                success: function(data) {
                    body.find('.frm #txt-id').val(parseInt(data.id) + 1);
                    body.find('.frm #txt-od').val(parseInt(data.id) + 1);
                }
            });
        }
        //btn edit Data
        body.on('click', '.btnEdit', function() {
            var eThis = $(this);
            if (frmOpt == 1) {
                getEditSlide(eThis);
            } else if (frmOpt == 2) {
                getEditCategory(eThis);
            } else if (frmOpt == 3) {
                getEditSubCate(eThis);
            } else if (frmOpt == 4) {
                getEditProduct(eThis);
            }
        });
        //txt Limit
        $('#txtLimit').change(function() {
            e = $(this).val();
            curPage.text(1);
            s = 0;
            get();
        });
        //btn Next
        $('#btnNext').click(function() {
            if (parseInt(curPage.text()) == parseInt(totalPage.text())) {
                return;
            }
            curPage.text(parseInt(curPage.text()) + 1);
            s = s + parseInt(e);
            get();
        });
        //btn Back
        $('#btnBack').click(function() {
            if (parseInt(curPage.text()) == 1) {
                return;
            }
            curPage.text(parseInt(curPage.text()) - 1);
            s = s - parseInt(e);
            get();
        });
        //search data
        $('.btnSearch').click(function() {
            searchOpt = 1;
            get();
        });
        //save Slide
        function saveSlide(eThis) {
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var name = Parent.find('#txt-name');
            var od = Parent.find('#txt-od');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var photo = Parent.find('#txt-photo');
            var file = Parent.find('#txt-file');
            if (name.val() == "") {
                alert('please input a name');
                name.focus();
                return;
            }
            $.ajax({
                url: 'action/save-slide.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    eThis.html('<i class="fa fa-spinner fa-spin"></i> wait...');
                    eThis.css({
                        "pointer-events": "none"
                    })
                },
                success: function(data) {
                    eThis.html('<i class="fas fa-save"></i> save');
                    eThis.css({
                        "pointer-events": "auto"
                    })
                    if (data.dpl == true) {
                        alert('duplicate name');
                        name.focus();
                        return;
                    }
                    if (data.edit == false) {
                        var tr = `  <tr>
                                <td>${data.id}</td>
                                <td>${name.val()}</td>
                                <td>${od.val()}</td>
                                <td><img src="img/${photo.val()}" alt="${photo.val()}"></td>
                                <td class='status'>${status.val()}</td>
                                <td>${btnEdit}</td>
                            </tr>
                        `;
                        tblData.find('tr:eq(0)').after(tr);
                        name.val('');
                        file.val('');
                        photo.val('');
                        imgBox.css({
                            "background-image": "url(img/icon/bg-img.png)"
                        });
                        name.focus();
                        id.val(data.id + 1);
                        od.val(data.id + 1);
                    } else {
                        tblData.find('tr:eq(' + trInd + ') td:eq(1)').text(name.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(3) img').attr("src", "img/" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(3) img').attr("alt", "" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(2)').text(od.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(4)').text(status.val());
                        tblData.find('tr:eq(' + trInd + ')').addClass('bg');
                        $('.popup').remove();
                    }
                }
            });
        }
        //get slide
        function getSlide() {
            var th = `
                    <tr>
                        <th width='50'>ID</th>
                        <th>Name</th>
                        <th width='50'>OD</th>
                        <th width='50'>Photo</th>
                        <th width='50'>Status</th>
                        <th width='70'>Action</th>
                    </tr>
                    `;
            var txt = "";
            $.ajax({
                url: 'action/get-slide.php',
                type: 'POST',
                data: {
                    's': s,
                    'e': e,
                    'searchOpt': searchOpt,
                    'searchText': searchText.val(),
                    'searchFld': searchFld.val()
                },
                // contentType : false,
                cache: false,
                // processData : false,
                dataType: "json",
                beforeSend: function() {
                    body.append(waiting);
                },
                success: function(data) {
                    // alert(data.length);
                    if (data.length <= 0) {
                        tblData.html(th);
                        $('.waiting').remove();
                        return;
                    }
                    totalData.text(data[0]['total']);
                    totalPage.text(Math.ceil(data[0]['total'] / e));
                    for (i in data) {
                        txt += `
                        <tr>
                            <td>${data[i]['id']}</td>
                            <td>${data[i]['name']}</td>
                            <td>${data[i]['od']}</td>
                            <td width='50'><img src="img/${data[i]['img']}" alt="${data[i]['img']}"></td>
                            <td class="status">${data[i]['status']}</td>
                            <td>${btnEdit}</td>
                        </tr>
                        `;
                    }
                    tblData.html(th + txt);
                    $('.waiting').remove();
                }
            });
        }
        //get edit slide
        function getEditSlide(eThis) {
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            var name = Parent.find('td:eq(1)').text();
            var img = Parent.find('td:eq(3) img').attr('alt');
            var od = Parent.find('td:eq(2)').text();
            var status = Parent.find('td:eq(4)').text();
            trInd = Parent.index();
            // alert(trInd);
            body.append(popup);
            $(".popup").load("frm/" + frm[frmOpt], function(responseTxt, statusTxt, xhr) {
                if (statusTxt == "success")
                    body.find('.frm p').text($('.bar1').find('.h-title').text());
                body.find('.frm #txt-edit-id').val(id);
                body.find('.frm #txt-id').val(id);
                body.find('.frm #txt-name').val(name);
                body.find('.frm #txt-od').val(od);
                body.find('.frm #txt-status').val(status);
                body.find('.frm #txt-photo').val(img);
                body.find('.frm .img-box').css({
                    "background-image": "url('img/" + img + "')"
                });

                if (statusTxt == "error")
                    alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //Click Status
        $('.txt-status').click(function(){
            alert("Samady");
        });
        //save category
        function saveCategory(eThis) {
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var name = Parent.find('#txt-name');
            var od = Parent.find('#txt-od');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var photo = Parent.find('#txt-photo');
            var file = Parent.find('#txt-file');
            if (name.val() == "") {
                alert('please input a name');
                name.focus();
                return;
            }
            $.ajax({
                url: 'action/save-category.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    eThis.html('<i class="fa fa-spinner fa-spin"></i> wait...');
                    eThis.css({
                        "pointer-events": "none"
                    })
                },
                success: function(data) {
                    eThis.html('<i class="fas fa-save"></i> save');
                    eThis.css({
                        "pointer-events": "auto"
                    })
                    if (data.dpl == true) {
                        alert('duplicate name');
                        name.focus();
                        return;
                    }
                    if (data.edit == false) {
                        var tr = `  <tr>
                                <td>${data.id}</td>
                                <td>${name.val()}</td>
                                <td>${od.val()}</td>
                                <td><img src="img/${photo.val()}" alt="${photo.val()}"></td>
                                <td>${status.val()}</td>
                                <td>${btnEdit}</td>
                            </tr>
                        `;
                        tblData.find('tr:eq(0)').after(tr);
                        name.val('');
                        file.val('');
                        photo.val('');
                        imgBox.css({
                            "background-image": "url(img/icon/bg-img.png)"
                        });
                        name.focus();
                        id.val(data.id + 1);
                        od.val(data.id + 1);
                    } else {
                        tblData.find('tr:eq(' + trInd + ') td:eq(1)').text(name.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(3) img').attr("src", "img/" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(3) img').attr("alt", "" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(2)').text(od.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(4)').text(status.val());
                        tblData.find('tr:eq(' + trInd + ')').addClass('bg');
                        $('.popup').remove();
                    }
                }
            });
        }
        //get category
        function getCategory() {
            var th = `
                    <tr>
                        <th width='50'>ID</th>
                        <th>Name</th>
                        <th width='50'>OD</th>
                        <th width='50'>Photo</th>
                        <th width='50'>Status</th>
                        <th width='70'>Action</th>
                    </tr>
                    `;
            var txt = "";
            $.ajax({
                url: 'action/get-category.php',
                type: 'POST',
                data: {
                    's': s,
                    'e': e,
                    'searchOpt': searchOpt,
                    'searchText': searchText.val(),
                    'searchFld': searchFld.val()
                },
                // contentType : false,
                cache: false,
                // processData : false,
                dataType: "json",
                beforeSend: function() {
                    body.append(waiting);
                },
                success: function(data) {
                    // alert(data.length);
                    if (data.length <= 0) {
                        tblData.html(th);
                        $('.waiting').remove();
                        return;
                    }
                    totalData.text(data[0]['total']);
                    totalPage.text(Math.ceil(data[0]['total'] / e));
                    for (i in data) {
                        txt += `
                        <tr>
                            <td>${data[i]['id']}</td>
                            <td>${data[i]['name']}</td>
                            <td>${data[i]['od']}</td>
                            <td width='50'><img src="img/${data[i]['img']}" alt="${data[i]['img']}"></td>
                            <td>${data[i]['status']}</td>
                            <td>${btnEdit}</td>
                        </tr>
                        `;
                    }
                    tblData.html(th + txt);
                    $('.waiting').remove();
                }
            });
        }
        //get edit category
        function getEditCategory(eThis) {
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            var name = Parent.find('td:eq(1)').text();
            var img = Parent.find('td:eq(3) img').attr('alt');
            var od = Parent.find('td:eq(2)').text();
            var status = Parent.find('td:eq(4)').text();
            trInd = Parent.index();
            // alert(trInd);
            body.append(popup);
            $(".popup").load("frm/" + frm[frmOpt], function(responseTxt, statusTxt, xhr) {
                if (statusTxt == "success")
                    body.find('.frm p').text($('.bar1').find('.h-title').text());
                body.find('.frm #txt-edit-id').val(id);
                body.find('.frm #txt-id').val(id);
                body.find('.frm #txt-name').val(name);
                body.find('.frm #txt-od').val(od);
                body.find('.frm #txt-status').val(status);
                body.find('.frm #txt-photo').val(img);
                body.find('.frm .img-box').css({
                    "background-image": "url('img/" + img + "')"
                });

                if (statusTxt == "error")
                    alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //save SubCategory
        function saveSubCate(eThis) {
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var cateId = Parent.find('#txt-cateId');
            var cateName = Parent.find("#txt-cateId option:selected").text()
            var name = Parent.find('#txt-name');
            var od = Parent.find('#txt-od');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var photo = Parent.find('#txt-photo');
            var file = Parent.find('#txt-file');
            if (name.val() == "") {
                alert('please input a name');
                name.focus();
                return;
            } else if (cateId.val() == '0') {
                alert('please Select Value');
                name.focus();
                return;
            }
            $.ajax({
                url: 'action/save-sub-cate.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    eThis.html('<i class="fa fa-spinner fa-spin"></i> wait...');
                    eThis.css({
                        "pointer-events": "none"
                    })
                },
                success: function(data) {
                    eThis.html('<i class="fas fa-save"></i> save');
                    eThis.css({
                        "pointer-events": "auto"
                    })
                    if (data.dpl == true) {
                        alert('duplicate name');
                        name.focus();
                        return;
                    }
                    if (data.edit == false) {
                        var tr = `  <tr>
                                <td>${data.id}</td>
                                <td><span hidden>${cateId.val()}</span>${cateName}</td>
                                <td>${name.val()}</td>
                                <td>${od.val()}</td>
                                <td><img src="img/${photo.val()}" alt="${photo.val()}"></td>
                                <td>${status.val()}</td>
                                <td>${btnEdit}</td>
                            </tr>
                        `;
                        tblData.find('tr:eq(0)').after(tr);
                        name.val('');
                        file.val('');
                        photo.val('');
                        cateId.val('');
                        imgBox.css({
                            "background-image": "url(img/icon/bg-img.png)"
                        });
                        name.focus();
                        id.val(data.id + 1);
                        od.val(data.id + 1);
                    } else {
                        tblData.find('tr:eq(' + trInd + ') td:eq(1)').html('<span hidden>' + cateId.val() + '</span>' + cateName);
                        tblData.find('tr:eq(' + trInd + ') td:eq(2)').text(name.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(4) img').attr("src", "img/" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(4) img').attr("alt", "" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(3)').text(od.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(5)').text(status.val());
                        tblData.find('tr:eq(' + trInd + ')').addClass('bg');
                        $('.popup').remove();
                    }
                }
            });
        }
        //get getSubCategory
        function getSubCate() {
            var th = `
                    <tr>
                        <th width='50'>ID</th>
                        <th width='150'>CateName</th>
                        <th>Name</th>
                        <th width='50'>OD</th>
                        <th width='50'>Photo</th>
                        <th width='50'>Status</th>
                        <th width='70'>Action</th>
                    </tr>
                    `;
            var txt = "";
            $.ajax({
                url: 'action/get-sub-cate.php',
                type: 'POST',
                data: {
                    's': s,
                    'e': e,
                    'searchOpt': searchOpt,
                    'searchText': searchText.val(),
                    'searchFld': searchFld.val()
                },
                // contentType : false,
                cache: false,
                // processData : false,
                dataType: "json",
                beforeSend: function() {
                    // body.append(waiting);    
                },
                success: function(data) {
                    // alert(data.length);
                    if (data.length <= 0) {
                        tblData.html(th);
                        $('.waiting').remove();
                        return;
                    }
                    totalData.text(data[0]['total']);
                    totalPage.text(Math.ceil(data[0]['total'] / e));
                    for (i in data) {
                        txt += `
                        <tr>
                            <td>${data[i]['id']}</td>
                            <td><span hidden>${data[i]['cate_id']}</span> ${data[i]['cate_name']}</td>
                            <td>${data[i]['name']}</td>
                            <td>${data[i]['od']}</td>
                            <td width='50'><img src="img/${data[i]['img']}" alt="${data[i]['img']}"></td>
                            <td>${data[i]['status']}</td>
                            <td>${btnEdit}</td>
                        </tr>
                        `;
                    }
                    tblData.html(th + txt);
                    $('.waiting').remove();
                }
            });
        }
        //get edit SubCategory
        function getEditSubCate(eThis) {
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            var cateId = Parent.find('td:eq(1) span').text();
            var name = Parent.find('td:eq(2)').text();
            var img = Parent.find('td:eq(4) img').attr('alt');
            var od = Parent.find('td:eq(3)').text();
            var status = Parent.find('td:eq(5)').text();
            trInd = Parent.index();
            // alert(trInd);
            // alert(cateId);
            body.append(popup);
            $(".popup").load("frm/" + frm[frmOpt], function(responseTxt, statusTxt, xhr) {
                if (statusTxt == "success")
                    body.find('.frm p').text($('.bar1').find('.h-title').text());
                body.find('.frm #txt-edit-id').val(id);
                body.find('.frm #txt-id').val(id);
                body.find('.frm #txt-name').val(name);
                body.find('.frm #txt-cateId').val(cateId);
                body.find('.frm #txt-od').val(od);
                body.find('.frm #txt-status').val(status);
                body.find('.frm #txt-photo').val(img);
                body.find('.frm .img-box').css({
                    "background-image": "url('img/" + img + "')"
                });

                if (statusTxt == "error")
                    alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //get sub categories by category
        body.on('change', '.frm-product #txt-cate', function() {
            var id = $(this).val();
            // alert(id);/
            get_sub_by_cate(id, 0);

        });
        function get_sub_by_cate(id, optionSelect) {
            var txt = '<option value="0">---Select one item---</option>';
            if (id == 0) {
                return;
            }
            $.ajax({
                url: 'action/get-sub-by-cate.php',
                type: 'POST',
                data: {
                    'id': id
                },
                // contentType : false,
                cache: false,
                // processData : false,/
                dataType: "json",
                beforeSend: function() {
                    // body.append(waiting);//
                },
                success: function(data) {
                    // alert(data.length);/
                    for (i = 0; i < data.length; i++) {
                        txt += `<option value="${data[i]['id']}">${data[i]['name']}</option>`;
                    }
                    $('.frm-product').find('#txt-subCate').html(txt);
                    if (optionSelect != 0) {
                        body.find('.frm #txt-subCate').val(optionSelect);
                    }
                }
            });
        }
        //save Product
        function saveProduct(eThis) {
            tinymce.triggerSave();
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var name = Parent.find('#txt-name');
            var slide = Parent.find('#txt-slide');
            var slideName = Parent.find("#txt-slide option:selected").text()
            var cate = Parent.find('#txt-cate');
            var cateName = Parent.find("#txt-cate option:selected").text()
            var subCate = Parent.find('#txt-subCate');
            var subCateName = Parent.find("#txt-subCate option:selected").text()
            var des = Parent.find('#txt-des');
            var price = Parent.find('#txt-price');
            var dis = Parent.find('#txt-dis');
            var price_dis = Parent.find('#txt-price-dis');
            var od = Parent.find('#txt-od');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box2');
            var photo = Parent.find('#txt-photo');
            var file = Parent.find('#txt-file');

            // var cateName = Parent.find("#txt-cateId option:selected").text()
            // var name = Parent.find('#txt-name');
            if (name.val() == "") {
                alert('please input a name');
                name.focus();
                return;
            }
            $.ajax({
                url: 'action/save-product.php',
                type: 'POST',
                data: frm_data,
                contentType: false,
                cache: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    eThis.html('<i class="fa fa-spinner fa-spin"></i> wait...');
                    eThis.css({
                        "pointer-events": "none"
                    })
                },
                success: function(data) {
                    eThis.html('<i class="fas fa-save"></i> save');
                    eThis.css({
                        "pointer-events": "auto"
                    })
                    var imgList = (data.img).split(",");
                    if (data.dpl == true) {
                        alert('duplicate name');
                        name.focus();
                        return;
                    }
                    if (data.edit == false) {
                        var tr = `  <tr>
                                <td>${data.id}</td>
                                <td>${name.val()}</td>
                                <td>${price_dis.val()}</td>
                                <td><span hidden>${slide.val()}</span>${slideName}</td>
                                <td><span hidden>${cate.val()}</span>${cateName}</td>
                                <td><span hidden>${subCate.val()}</span>${subCateName}</td>
                                <td>0</td>
                                <td>0</td>
                                <td>${od.val()}</td>
                                <td><img src="img/${photo.val()}" alt="${photo.val()}"></td>
                                <td>${status.val()}</td>
                                <td>${btnEdit}</td>
                                <td hidden>${imgList}</td>
                            </tr>
                        `;
                        tblData.find('tr:eq(0)').after(tr);
                        name.val('');
                        file.val('');
                        photo.val('');
                        tinyMCE.activeEditor.setContent('');
                        imgBox.css({
                            "background-image": "url(img/icon/bg-img.png)"
                        });
                        name.focus();
                        slide.val('');
                        cate.val('');
                        subCate.val('');
                        des.val('');
                        price.val('');
                        dis.val('');
                        price_dis.val('');
                        id.val(data.id + 1);
                        od.val(data.id + 1);
                    } else {
                        tblData.find('tr:eq(' + trInd + ') td:eq(1)').text(name.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(2)').text(price_dis.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(3)').html(slide.find("option:selected").text());
                        tblData.find('tr:eq(' + trInd + ') td:eq(4)').html(cate.find("option:selected").text());
                        tblData.find('tr:eq(' + trInd + ') td:eq(5)').html(subCate.find("option:selected").text());
                        tblData.find('tr:eq(' + trInd + ') td:eq(8)').text(od.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(10)').text(status.val());
                        tblData.find('tr:eq(' + trInd + ') td:eq(9) img').attr("src", "img/" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(9) img').attr("alt", "" + photo.val() + "");
                        tblData.find('tr:eq(' + trInd + ') td:eq(12)').text(imgList);
                        tblData.find('tr:eq(' + trInd + ')').addClass('bg');

                        $('.popup').remove();
                    }
                }
            });
        }
        //get Product
        function getProduct() {
            var th = `
                    <tr>
                        <th width='50'>ID</th>
                        <th>Name</th>
                        <th width='50'>PriceDis</th>
                        <th width='150'>Slide</th>
                        <th width='150'>Category</th>
                        <th width='150'>Sub-Cate</th>
                        <th width='50'>Uid</th>
                        <th width='50'>Click</th>
                        <th width='50'>OD</th>
                        <th width='150'>Photo</th>
                        <th width='50'>Status</th>
                        <th width='70'>Action</th>
                    </tr>
                    `;
            var txt = "";
            $.ajax({
                url: 'action/get-product.php',
                type: 'POST',
                data: {
                    's': s,
                    'e': e,
                    'searchOpt': searchOpt,
                    'searchText': searchText.val(),
                    'searchFld': searchFld.val()
                },
                // contentType : false,
                cache: false,
                // processData : false,
                dataType: "json",
                beforeSend: function() {
                    // body.append(waiting);
                },
                success: function(data) {
                    // alert(data.length);
                    // alert(data[1]['cate_id']);
                    if (data.length <= 0) {
                        tblData.html(th);
                        $('.waiting').remove();
                        return;
                    }
                    var txt = '0';
                    totalData.text(data[0]['total']);
                    totalPage.text(Math.ceil(data[0]['total'] / e));
                    for (i in data) {
                        var img = data[i]['img'].split(" ");
                        txt += `
                        <tr>
                            <td>${data[i]['id']}</td>
                            <td>${data[i]['name']}</td>
                            <td>${data[i]['price_dis']+" $"}</td>
                            <td><span hidden>${data[i]['slide_id']}</span> ${data[i]['slide_name']}</td>
                            <td><span hidden>${data[i]['cate_id']}</span> ${data[i]['cate_name']}</td>
                            <td><span hidden>${data[i]['sub_id']}</span> ${data[i]['sub_name']}</td>
                            <td>${data[i]['uid']}</td>
                            <td>${data[i]['click']}</td>
                            <td>${data[i]['od']}</td>
                            <td width='50'><img src="img/${img[0]}" alt="${img[0]}"></td>
                            <td>${data[i]['status']}</td>
                            <td>${btnEdit}</td>
                            <td hidden>${data[i]['img']}</td>
                        </tr>
                        `;
                    }
                    tblData.html(th + txt);
                    $('.waiting').remove();
                }
            });
        }
        //get edit product
        function getEditProduct(eThis) {
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            trInd = Parent.index();
            var img = Parent.find('td:eq(12)').text();
            var imgList = img.split(" ");
            // alert(trInd);
            body.append(popup);
            $(".popup").load("frm/" + frm[frmOpt], function(responseTxt, statusTxt, xhr) {
                if (statusTxt == "success")
                    body.find('.frm #txt-edit-id').val(id);
                // alert(id);
                $.ajax({
                    url: 'action/get-product-edit.php',
                    type: 'POST',
                    data: {
                        'id': id
                    },
                    // contentType : false,
                    cache: false,
                    // processData : false,
                    dataType: "json",
                    beforeSend: function() {
                        body.append(waiting);
                    },
                    success: function(data) {
                        body.find('.frm #txt-id').val(id);
                        body.find('.frm #txt-name').val(data.name);
                        body.find('.frm #txt-slide').val(data.slide_id);
                        body.find('.frm #txt-cate').val(data.cate_id);

                        body.find('.frm #txt-price').val(data.price);
                        body.find('.frm #txt-dis').val(data.dis);
                        body.find('.frm #txt-price-dis').val(data.price_dis);
                        body.find('.frm #txt-des').val(data.des);
                        body.find('.frm #txt-od').val(data.od);
                        body.find('.frm #txt-status').val(data.status);
                        get_sub_by_cate(data.cate_id, data.sub_id);

                        imgList.forEach((e, i) => {
                            body.find('.frm .img-box2').eq(i).css({
                                "background-image": "url('img/" + e + "')"
                            });
                            body.find('.frm .txt-photo').eq(i).val(e);
                        });
                        calleditor();
                        $('.waiting').remove();
                    }
                });

                if (statusTxt == "error")
                    alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
         //calleditor
         function calleditor(){
            tinymce.remove();
            tinymce.init({selector:"textarea",theme: "modern",width: "760",height:"380",relative_urls: false, remove_script_host: false,
            file_browser_callback:function(field_name, url, type, win){
            var filebrowser = "js/filebrowser.php";
            filebrowser += (filebrowser.indexOf("?") < 0) ? "?type=" + type : "&type=" + type;
            tinymce.activeEditor.windowManager.open({
            title : "Insert Photo",
            width : 660,
            height : 500,
            url : filebrowser
            }, {
            window : win,
            input : field_name
            });
            return false;
            },
            plugins: [
                    "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                    "searchreplace wordcount visualblocks visualchars code fullscreen",
                    "insertdatetime media nonbreaking save table contextmenu directionality",
                    "emoticons template paste textcolor colorpicker textpattern imagetools media code",	
            ],
            menubar:true,toolbar1: "undo redo | insert | sizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image ",
            toolbar2:"fontselect | fontsizeselect | forecolor media code",
            });
        }
    });
</script>

</html>