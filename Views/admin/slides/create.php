<?php
if (isset($_SESSION['max_slide'])) {
    $max_slide = $_SESSION['max_slide'];
    unset($_SESSION['max_slide']);
}

?>

<!-- quando o usuario tentar cadastrar mais do que 5 imagem -->
<?php if (isset($max_slide)): ?>
    <div class="alert alert-danger text-center">
        <?= $max_slide ?>
    </div>
<?php endif; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <div class="card shadow">
                <div class="card-header text-white">
                    <h4 class="mb-0">Cadastrar Slides</h4>
                </div>

                <div class="card-body">
                    <form action="/admin/home/slides/store" method="POST" enctype="multipart/form-data">

                        <!-- Título -->
                        <div class="mb-2">
                            <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Título">
                        </div>

                        <!-- Descrição -->
                        <div class="mb-2">
                            <textarea id="descricao" name="descricao" class="form-control" placeholder="Descrição"></textarea>
                        </div>

                        <!-- Imagem -->
                        <div class="mb-2">
                            <input type="file" id="imagem" name="imagem" class="form-control" accept="image/*">
                        </div>

                        <button type="button" class="btn btn-primary mb-3" onclick="addSlide()">
                            Adicionar
                        </button>

                        <hr>

                        <!-- Preview -->
                        <div class="row" id="preview"></div>

                        <!-- Inputs escondidos -->
                        <div id="hiddenInputs"></div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-success">
                                Finalizar
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>


<script>
    let slides = [];

    function addSlide() {
        const titulo = document.getElementById('titulo').value;
        const descricao = document.getElementById('descricao').value;
        const imagemInput = document.getElementById('imagem');

        if (!titulo || !descricao || !imagemInput.files[0]) {
            alert("Preencha todos os campos.");
            return;
        }

        slides.push({
            titulo: titulo,
            descricao: descricao,
            imagem: imagemInput.files[0]
        });

        renderPreview();
        updateHiddenInputs();
        clearFields();
    }

    function clearFields() {
        document.getElementById('titulo').value = "";
        document.getElementById('descricao').value = "";
        document.getElementById('imagem').value = "";
    }

    function renderPreview() {
        const preview = document.getElementById('preview');
        preview.innerHTML = "";

        slides.forEach((slide, index) => {
            const reader = new FileReader();

            reader.onload = function(e) {
                const col = document.createElement("div");
                col.className = "col-12 col-md-6 col-lg-4 mt-3";

                col.innerHTML = `
                <div class="card position-relative">
                    <img src="${e.target.result}" class="card-img-top">

                    <button type="button"
                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                        onclick="removeSlide(${index})">
                        X
                    </button>

                    <div class="card-body">
                        <strong>${slide.titulo}</strong>
                        <p>${slide.descricao}</p>
                    </div>
                </div>
            `;

                preview.appendChild(col);
            }

            reader.readAsDataURL(slide.imagem);
        });
    }

    function removeSlide(index) {
        slides.splice(index, 1);
        renderPreview();
        updateHiddenInputs();
    }

    // function updateHiddenInputs() {
    //     const container = document.getElementById('hiddenInputs');
    //     container.innerHTML = "";

    //     slides.forEach((slide, index) => {
    //         const fileInput = document.createElement("input");
    //         fileInput.type = "file";
    //         fileInput.name = `slides[${index}][imagem]`;

    //         const dt = new DataTransfer();
    //         dt.items.add(slide.imagem);
    //         fileInput.files = dt.files;

    //         const tituloInput = document.createElement("input");
    //         tituloInput.type = "hidden";
    //         tituloInput.name = `slides[${index}][titulo]`;
    //         tituloInput.value = slide.titulo;

    //         const descInput = document.createElement("input");
    //         descInput.type = "hidden";
    //         descInput.name = `slides[${index}][descricao]`;
    //         descInput.value = slide.descricao;

    //         container.appendChild(fileInput);
    //         container.appendChild(tituloInput);
    //         container.appendChild(descInput);
    //     });
    // }

    function updateHiddenInputs() {
        const container = document.getElementById('hiddenInputs');
        container.innerHTML = "";

        slides.forEach((slide, index) => {
            const fileInput = document.createElement("input");
            fileInput.type = "file";
            fileInput.name = `slides[${index}][imagem]`;
            fileInput.style.display = "none"; // ✅ esconder

            const dt = new DataTransfer();
            dt.items.add(slide.imagem);
            fileInput.files = dt.files;

            const tituloInput = document.createElement("input");
            tituloInput.type = "hidden";
            tituloInput.name = `slides[${index}][titulo]`;
            tituloInput.value = slide.titulo;

            const descInput = document.createElement("input");
            descInput.type = "hidden";
            descInput.name = `slides[${index}][descricao]`;
            descInput.value = slide.descricao;

            container.appendChild(fileInput);
            container.appendChild(tituloInput);
            container.appendChild(descInput);
        });
    }
</script>