<?php
if (isset($_SESSION['slide'])) {
    $slide = $_SESSION['slide'];
    unset($_SESSION['slide']);
}

?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <div class="card shadow">
                <div class="card-header text-white">
                    <h4 class="mb-0">Editar Slide</h4>
                </div>

                <div class="card-body">
                    <form action="/admin/home/slides/update" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="id" value="<?= $slide['id'] ?>">

                        <!-- Título -->
                        <div class="mb-2">
                            <input type="text" name="titulo" class="form-control"
                                value="<?= $slide['titulo'] ?>">
                        </div>

                        <!-- Descrição -->
                        <div class="mb-2">
                            <textarea name="descricao" class="form-control"><?= $slide['descricao'] ?></textarea>
                        </div>

                        <!-- Nova Imagem -->
                        <div class="mb-3">
                            <input type="file" id="imagem" name="imagem" class="form-control" accept="image/*">
                        </div>

                        <div class="row">
                            <!-- Imagem atual -->
                            <div class="col-md-6">
                                <h6>Imagem atual</h6>
                                <div class="card">
                                    <img src="/public/assets/uploads/slides/<?= $slide['imagem'] ?>" class="card-img-top">
                                </div>
                            </div>

                            <!-- Preview nova imagem -->
                            <div class="col-md-6">
                                <h6>Nova imagem</h6>
                                <div id="previewNovaImagem"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success">Atualizar</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>



<script>
    document.getElementById('imagem').addEventListener('change', function() {
        const preview = document.getElementById('previewNovaImagem');
        preview.innerHTML = "";

        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function(e) {
            const div = document.createElement("div");
            div.className = "card position-relative";

            div.innerHTML = `
            <img src="${e.target.result}" class="card-img-top">

            <button type="button"
                class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                onclick="removerImagem()">
                X
            </button>
        `;

            preview.appendChild(div);
        }

        reader.readAsDataURL(file);
    });

    function removerImagem() {
        document.getElementById('imagem').value = "";
        document.getElementById('previewNovaImagem').innerHTML = "";
    }
</script>