<?php
if (isset($_SESSION['slides'])) {
    $slides = $_SESSION['slides'];
    unset($_SESSION['slides']);
}

if(isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>



<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger text-center">
        <?= $error ?>
    </div>
<?php endif; ?>




<div class="container-fluid vh-100 d-flex flex-column">


    <h2 class="py-3 text-center">Gerenciar Slides</h2>

    <div class="row flex-fill">
        <div class="col-12 d-flex flex-column">

            <div class="table-responsive flex-fill overflow-auto">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Título</th>
                            <th>Descrição</th>
                            <th>Imagem</th>
                            <th>Data Criação</th>
                            <th class="text-center" colspan="2">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($slides)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-danger fw-bold">
                                    Nenhuma imagem cadastrada
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($slides as $slide): ?>
                            <tr>
                                <td><?= htmlspecialchars($slide['titulo']) ?></td>

                                <td>
                                    <?= htmlspecialchars(mb_strimwidth($slide['descricao'], 0, 50, '...')) ?>
                                </td>

                                <td>
                                    <?php if (!empty($slide['imagem'])): ?>
                                        <img src="/public/assets/uploads/slides/<?= $slide['imagem'] ?>"
                                            width="100"
                                            class="img-fluid rounded">
                                    <?php else: ?>
                                        <span class="text-muted">Sem imagem</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars($slide['created_at']) ?></td>

                                <td class="text-center">
                                    <a href="/admin/home/slides/edit/<?= $slide['id'] ?>"
                                        class="btn btn-primary btn-sm">
                                        Editar
                                    </a>
                                </td>

                                <td class="text-center">
                                    <a href="/admin/home/slides/delete/<?= $slide['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir?')">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>