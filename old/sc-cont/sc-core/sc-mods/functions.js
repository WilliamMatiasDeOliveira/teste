/* 	FORM RESET
		--------------------------------------------------  */

function resetForm(form) {
    document.getElementById(form).reset();
    $("#form").trigger("reset");
    if (document.getElementById("texto")) {
        tinyMCE.activeEditor.setContent("");
    }
}

/* 	CHECK EMPTY FIELDS - COMPARE
		--------------------------------------------------  */

function checkEmptyFields(form, fields, message) {
    var myFormError = 0;
    var myFormValues = 0;
    var myForm = document.getElementById(form);

    myForm.onsubmit = function (e) {
        fields.forEach(function (item, indice, array) {
            if (item == "texto" || item == "embed") {
                checkValue = tinyMCE.get(item).getContent();
            } else {
                checkValue = document.getElementById(item).value;
            }
            if (checkValue != "") {
                myFormValues++;
            }
        });
        if (myFormValues == "") {
            myFormError = 1;
            alert(message);
        } else {
            myFormError = 0;
        }
        if (myFormError == 1) {
            e.preventDefault();
        }
        // console.log(myFormError);
    };
}

/* 	EDITOR
		--------------------------------------------------  */

function loadEditor(field_class, file_manager_path, editor_access_key) {
    tinymce.init({
        selector: "." + field_class,
        language: "pt_BR",
        relative_urls: false,
        remove_script_host: false,
        plugins: [
            "wordcount autoresize advlist autolink lists link filemanager responsivefilemanager image charmap print preview anchor",
            "charmap visualblocks visualblocks",
            "searchreplace visualblocks code fullscreen",
            "insertdatetime media table paste code imagetools quickbars emoticons",
            "accordion",
        ],
        contextmenu: false,
        menubar: false,
        toolbar: [
            "removeformat | bold italic underline | " +
                "alignleft aligncenter alignright alignjustify wordcount| responsivefilemanager image link media | " +
                "outdent indent numlist bullist accordion| forecolor backcolor | " +
                "emoticons | pastetext | formatselect | code",
            "table tabledelete | tableprops tablerowprops tablecellprops | tableinsertrowbefore tableinsertrowafter tabledeleterow | tableinsertcolbefore tableinsertcolafter tabledeletecol",
        ],
        min_height: 300,
        mobile: {
            menubar: false,
        },

        setup: function (editor) {
            editor.on("GetContent", function (e) {
                e.content = e.content.replace(/contenteditable="false"/g, "");
            });

            editor.on("init", function () {
                this.getDoc().body.style.fontFamily = "Arial";
                this.getDoc().body.style.fontSize = ".90em";
            });
            editor.on("drop", (e) => {
                console.log(e);
            });
            editor.on("NodeChange", function (e) {
                e.element.querySelectorAll?.("img").forEach(function (img) {
                    if (!img.classList.contains("tinymce-img")) {
                        img.classList.add("tinymce-img");
                    }
                });
            });
        },

        external_filemanager_path: file_manager_path + "filemanager/",
        filemanager_title: "Gerenciador de Mídia",
        filemanager_access_key: editor_access_key,
        external_plugins: {
            accordion: file_manager_path + "tinymce/plugins/accordion/plugin.min.js",
            filemanager: file_manager_path + "filemanager/plugin.min.js",
            responsivefilemanager: file_manager_path + "tinymce/plugins/responsivefilemanager/plugin.min.js",
        },
    });
}

function loadEditorEmbed(field_class, editor_access_key) {
    tinymce.init({
        selector: "." + field_class,
        language: "pt_BR",
        relative_urls: false,
        remove_script_host: false,
        plugins: ["autoresize preview", "searchreplace visualblocks fullscreen", "media paste code"],
        contextmenu: false,
        menubar: false,
        toolbar: "media | code",
        min_height: 150,
        mobile: {
            menubar: false,
        },
        setup: function (editor) {
            editor.on("init", function () {
                this.getDoc().body.style.fontFamily = "Arial";
                this.getDoc().body.style.fontSize = ".90em";
            });
        },
    });
}

function responsive_filemanager_callback(field_id) {
    // console.log(field_id);
    var url = jQuery("#" + field_id).val();
    $("#fileModal").modal("hide");
}

/* 	CAPA
		--------------------------------------------------  */

/*  TROCA TAMANHO DA CAPA DE FORMA DINÂMICA */

function changeMainAspect(originalWidth, originalHeight, id, width, height) {
    var category = document.getElementById("categoria").value;
    if (category == id) {
        mainWidth = width;
        mainHeight = height;
    } else {
        mainWidth = originalWidth;
        mainHeight = originalHeight;
    }
    loadMainImage(mainWidth, mainHeight, "<?php echo SITE_MAIN_IMG_QUALITY; ?>", "cropImageModal", "cropImageDiv", "");
}

function loadMainImage(crop_width, crop_height, crop_quality, crop_modal, crop_div, capa) {
    var remBoundary = document.getElementsByClassName("cr-boundary");
    var remSlider = document.getElementsByClassName("cr-slider-wrap");
    while (remBoundary.length > 0) {
        remBoundary[0].parentNode.removeChild(remBoundary[0]);
        remSlider[0].parentNode.removeChild(remSlider[0]);
    }

    var crop_width = parseInt(crop_width, 10);
    crop_div_width = crop_width + 50;

    var crop_height = parseInt(crop_height, 10);
    crop_div_height = crop_height + 50;

    aspectRatio = (crop_width / crop_height).toFixed(2);

    if (crop_div_width > 320) {
        crop_div_width = 320;
        crop_div_height = Math.round(crop_div_width / aspectRatio);
    }

    if (crop_div_height > 280) {
        crop_div_height = 280;
        crop_div_width = Math.round(crop_div_height * aspectRatio);
    }

    crop_view_width = Math.round(crop_div_width - 30);
    crop_view_height = Math.round(crop_view_width / aspectRatio);

    var modal = document.getElementById(crop_modal);
    var span = document.getElementsByClassName("close-modal")[0];
    var span_c = document.getElementsByClassName("close-modal")[1];
    span.onclick = function () {
        modal.style.display = "none";
    };
    span_c.onclick = function () {
        modal.style.display = "none";
    };

    $(".gambar").attr("src", capa);
    var $uploadCrop, tempFilename, rawImg, imageId;

    $uploadCrop = $("#" + crop_div).croppie({
        viewport: {
            width: crop_view_width,
            height: crop_view_height,
        },
        boundary: {
            width: crop_div_width,
            height: crop_div_height,
        },
        enforceBoundary: true,
        enableExif: true,
    });
    $("#file_photo").click(function () {
        $uploadCrop
            .croppie("bind", {
                url: rawImg,
            })
            .then(function () {
                // console.log('jQuery bind complete');
            });
    });

    $(".item-img").on("change", function () {
        $uploadCrop.croppie("destroy");
        $uploadCrop = $("#" + crop_div).croppie({
            viewport: {
                width: crop_view_width,
                height: crop_view_height,
            },
            boundary: {
                width: crop_div_width,
                height: crop_div_height,
            },
            enforceBoundary: true,
            enableExif: true,
        });

        imageId = $(this).data("id");
        tempFilename = $(this).val();
        $("#cancelCropBtn").data("id", imageId);

        if (this.files && this.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $("#" + crop_div).addClass("ready");
                $("#" + crop_modal).show();
                $uploadCrop
                    .croppie("bind", {
                        url: e.target.result,
                        rawImg: e.target.result,
                    })
                    .then(function () {
                        // console.log('jQuery bind complete');
                    });
            };
            reader.readAsDataURL(this.files[0]);
        } else {
            alert("Não foi possível ler o arquivo, tente novamente");
        }
    });
    $("#cropImageBtn").on("click", function (ev) {
        $uploadCrop
            .croppie("result", {
                type: "base64",
                format: "jpeg",
                quality: crop_quality,
                size: { width: crop_width, height: crop_height },
            })
            .then(function (resp) {
                $("#item-img-output").attr("src", resp);
                $("#" + crop_modal).hide();
                $("#imagebase64").val(resp);
            });
    });
    // console.log(aspectRatio + '|' + crop_width + '|' + crop_height + '|' + crop_view_width + '|' + crop_view_height + '|' + crop_div_width + '|' + crop_div_height);
}

function removeCapa() {
    document.getElementById("file_photo").value = "";
    document.getElementById("imagebase64").value = "";
    document.getElementById("item-img-output").value = "";
    document.getElementById("item-img-output").removeAttribute("src");
    document.getElementById("sem_capa").value = "S";
}

/* 	DATATABLES - LISTAGENS
		--------------------------------------------------  */

function loadTableList(id, url_query, field, order, num_page) {
    var oTable = $("#" + id).DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        responsive: true,
        fixedHeader: true,
        searchDelay: 600,
        order: [[field, order]],
        sPaginationType: "full_numbers",
        lengthMenu: [
            [num_page, num_page * 2.5, num_page * 5],
            [num_page, num_page * 2.5, num_page * 5],
        ],
        // "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        // "dom": '<"top"rBlf>t<"bottom"ip><"clear">',
        // buttons: [
        //     { extend: 'print', text: '<i class="fas fa-print"></i>' }
        // ],
        ajax: {
            url: url_query,
            type: "POST",
        },
        language: {
            sEmptyTable: "Nenhum registro encontrado",
            sInfo: "Mostrando de _START_ até _END_ de _TOTAL_ registros",
            sInfoEmpty: "Mostrando 0 até 0 de 0 registros",
            sInfoFiltered: "(Filtrados de _MAX_ registros)",
            sInfoPostFix: "",
            sInfoThousands: ".",
            sLengthMenu: "_MENU_ &nbsp;&nbsp;resultados por página",
            sLoadingRecords: "Carregando...",
            sProcessing: "Processando...",
            sZeroRecords: "Nenhum registro encontrado",
            sSearch: "",
            sSearchPlaceholder: "",
            oPaginate: {
                sNext: "<i class='fas fa-angle-right'></i>",
                sPrevious: "<i class='fas fa-angle-left'></i>",
                sFirst: "<i class='fas fa-angle-double-left'></i>",
                sLast: "<i class='fas fa-angle-double-right'></i>",
            },
            oAria: {
                sSortAscending: ": Ordenar colunas de forma crescente",
                sSortDescending: ": Ordenar colunas de forma decrescente",
            },
        },
    });

    $("#searchButton").click(function () {
        oTable.search($(".dataTables_filter input").val()).draw();
    });

    $(".dataTables_filter input")
        .unbind()
        .bind("keyup", function (e) {
            if (e.keyCode == 13) {
                oTable.search(this.value).draw();
            }
            if (this.value == "") {
                oTable.search("").draw();
            }
            return;
        });
}

function loadTableListParams(id, url_query, field, order, num_page, params) {
    var oTable = $("#" + id).DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        responsive: true,
        fixedHeader: true,
        searchDelay: 600,
        order: [[field, order]],
        sPaginationType: "full_numbers",
        lengthMenu: [
            [num_page, num_page * 2.5, num_page * 5],
            [num_page, num_page * 2.5, num_page * 5],
        ],
        // "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        // "dom": '<"top"rBlf>t<"bottom"ip><"clear">',
        // buttons: [
        //     { extend: 'print', text: '<i class="fas fa-print"></i>' }
        // ],
        ajax: {
            url: url_query + params,
            type: "POST",
        },
        language: {
            sEmptyTable: "Nenhum registro encontrado",
            sInfo: "Mostrando de _START_ até _END_ de _TOTAL_ registros",
            sInfoEmpty: "Mostrando 0 até 0 de 0 registros",
            sInfoFiltered: "(Filtrados de _MAX_ registros)",
            sInfoPostFix: "",
            sInfoThousands: ".",
            sLengthMenu: "_MENU_ &nbsp;&nbsp;resultados por página",
            sLoadingRecords: "Carregando...",
            sProcessing: "Processando...",
            sZeroRecords: "Nenhum registro encontrado",
            sSearch: "",
            sSearchPlaceholder: "",
            oPaginate: {
                sNext: "<i class='fas fa-angle-right'></i>",
                sPrevious: "<i class='fas fa-angle-left'></i>",
                sFirst: "<i class='fas fa-angle-double-left'></i>",
                sLast: "<i class='fas fa-angle-double-right'></i>",
            },
            oAria: {
                sSortAscending: ": Ordenar colunas de forma crescente",
                sSortDescending: ": Ordenar colunas de forma decrescente",
            },
        },
    });

    $("#searchButton").click(function () {
        oTable.search($(".dataTables_filter input").val()).draw();
    });

    $(".dataTables_filter input")
        .unbind()
        .bind("keyup", function (e) {
            if (e.keyCode == 13) {
                oTable.search(this.value).draw();
            }
            if (this.value == "") {
                oTable.search("").draw();
            }
            return;
        });
}

/* 	TAGS
		--------------------------------------------------  */

function loadTags(field_class) {
    $("." + field_class).tagsInput({
        height: "28px",
        maxChars: 30,
        defaultText: "",
    });
}

/* 	CALENDARIO
		--------------------------------------------------  */

function loadCalendar(field_class) {
    $("." + field_class).pignoseCalendar({
        theme: "blue", // light, dark, blue
        lang: "pt",
        format: "DD/MM/YYYY",
    });
}

/* 	ALERTA
		--------------------------------------------------  */

function loadAlert(type, message) {
    toastr.options = {
        progressBar: true,
        positionClass: "toast-top-right",
        preventDuplicates: true,
        timeOut: "3500",
    };
    if (type == "success") {
        toastr.success(message);
    } else if (type == "error") {
        toastr.error(message);
    } else {
    }
}

function alerta_pop(link, msg) {
    if (confirm(msg)) {
        window.location = link;
    }
}

/* 	PAGINA ATIVA
		--------------------------------------------------  */

function activePage(group, page, subpage) {
    if (group != "") {
        var g_element = document.getElementById(group);
        g_element.classList.add("mm-active");
        g_element.setAttribute("aria-expanded", true);
    }
    if (subpage != "") {
        var s_element = document.getElementById(group + "-" + subpage);
        s_element.classList.add("mm-active");
        s_element.setAttribute("aria-expanded", true);

        var sub_element = document.getElementById(group + "-" + subpage + page);
        sub_element.classList.add("mm-active");
        sub_element.setAttribute("aria-expanded", true);
    } else {
        if (page != "") {
            var element = document.getElementById(page);
            element.classList.add("mm-active");
        }
    }
}

/* 	BANNER
		--------------------------------------------------  */

function clearBannerInfo() {
    document.getElementById("file_photo").value = "";
    document.getElementById("imagebase64").value = "";
    document.getElementById("item-img-output").value = "";
    document.getElementById("item-img-output").removeAttribute("src");
    document.getElementById("sem_capa").value = "";
    document.getElementById("cropImageDiv").innerHTML = "";
}

function getBannerDimensions(category, quality, banner) {
    var categoria = document.getElementById(category).value;
    if (categoria != "") {
        $.ajax({
            url: "ban-cat-search.php?id=" + categoria,
            type: "get",
            dataType: "JSON",
            // beforeSend : function(){
            //     $("#resultado").html("ENVIANDO...");
            // }
        })
            .done(function (response) {
                var len = response.length;
                for (var i = 0; i < len; i++) {
                    var largura = response[i].largura;
                    var altura = response[i].altura;
                }
                clearBannerInfo();
                loadMainImage(largura, altura, quality, "cropImageModal", "cropImageDiv", banner);
            })
            .fail(function (jqXHR, textStatus, msg) {
                alert(msg);
            });
    } else {
        clearBannerInfo();
    }
}

function loadBannerDimensions(category, quality, banner) {
    $("#" + category).change(function () {
        getBannerDimensions(category, quality, banner);
    });
    $("#file_photo").click(function () {
        var cat = document.getElementById("categoria").value;
        if (cat == "") {
            alert("Primeiro escolha a categoria do banner");
            return false;
        }
    });
}

/* 	GALERIA
		--------------------------------------------------  */

function listImageGallery(path, gallery_id, div) {
    $.ajax({
        type: "post",
        url: path + "?id=" + gallery_id,
        success: function (response) {
            $("#" + div).html(response);
        },
    });
}

function delGalleryPhoto(path, photo, gallery, path_list, div_list) {
    msg = "ATENÇÃO ! VOCÊ REALMENTE DESEJA EXCLUIR ESSA IMAGEM ?\nEssa ação não poderá ser revertida";
    if (confirm(msg)) {
        $.ajax({
            type: "get",
            url: path + "?img=" + photo + "&gal=" + gallery,
            // data: {
            //     user_name:name,
            // },
            success: function (response) {
                // We get the element having id of display_info and put the response inside it
                listImageGallery(path_list, gallery, div_list);
            },
        });
    }
}

function dropImages(path, gallery, width, height, path_list, div_list) {
    Dropzone.options.myfiles = {
        dictDefaultMessage: "Clique ou arraste as imagens aqui",
        url: path + "?id=" + gallery,
        resizeWidth: width,
        resizeHeight: height,
        acceptedFiles: "image/jpeg,image/png,image/gif",
        maxFilesize: 10, // MB
        resizeQuality: 0.9,
        init: function () {
            this.on("error", function (file, response) {
                setTimeout(function () {
                    alert("Ocorreu algum problema com o arquivo " + file.name + "\nSão aceitos arquivos do tipo JPG, PNG, GIF com até 10 Mb.");
                }, 1000);
            });
            this.on("queuecomplete", function () {
                var th = this;
                //setTimeout(function(){
                th.removeAllFiles();
                //},1000);
                listImageGallery(path_list, gallery, div_list);
            });
        },
    };
}

/* 	ABRIR MODAL
		--------------------------------------------------  */

function openModal(url, modal_id) {
    $(".modal-body").load(url, function () {
        $("#" + modal_id).modal({ show: true });
    });
}

/* 	CONVERTER DATA BR PARA US
		--------------------------------------------------  */

function formataStringData(data) {
    var dia = data.split("/")[0];
    var mes = data.split("/")[1];
    var ano = data.split("/")[2];

    return ano + "-" + ("0" + mes).slice(-2) + "-" + ("0" + dia).slice(-2);
}

/* 	ADICIONAR CAMPO
		--------------------------------------------------  */

function addRemoveField(field, title) {
    var addButton = $(".add_button");
    var wrapper = $(".field_wrapper");
    var fieldHTML =
        `
			<div class="position-relative form-group">
				<div class="input-group">
				    <input class="form-control" type="text" name="` +
        field +
        `[]" value="" required />
				    <div class="input-group-append">
				    	<a href="javascript:void(0);" class="btn btn-secondary icon-lg remove_button" title="` +
        title +
        `"><i class="fas fa-minus-circle"></i></a>
				    </div>
				</div>
			</div>
	    `;
    $(addButton).click(function () {
        $(wrapper).append(fieldHTML);
    });

    $(wrapper).on("click", ".remove_button", function (e) {
        e.preventDefault();
        $(this).parents(".position-relative").remove();
    });
}

/* 	CARREGAR CAMPO BASEADO EM OUTRO
		--------------------------------------------------  */

function loadFieldBasedOnField(main, secondary, message) {
    $("#" + main).change(function () {
        if ($("#" + main).val() != "") {
            $("#" + secondary).load("ind-col-search.php?id=" + $("#" + main).val());
        } else {
            $("#" + secondary).html('<option value="">' + message + "</option>");
        }
    });
}

/* 	COPIAR PARA O CLIPBOARD
		--------------------------------------------------  */

function copyToClipboard(text) {
    var inputc = document.body.appendChild(document.createElement("input"));
    inputc.value = text;
    inputc.focus();
    inputc.select();
    document.execCommand("copy");
    inputc.parentNode.removeChild(inputc);
    alert("Informação copiada");
}
