<?php
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if (isset($_SESSION['old'])) {
    $old = $_SESSION['old'];
    unset($_SESSION['old']);
}

if(isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="container login-container d-flex justify-content-center mt-5">
    <div class="col-12 col-md-5 col-lg-4 mt-5">

         <?php if (isset($message)): ?>
                <div class="alert alert-danger">
                    <p class="text-center">
                        <?= $message ?>
                    </p>
                </div>
            <?php endif; ?>

        <div class="card login-card mt-5">

            <div class="login-header">
                <h4><i class="fa fa-user-lock"></i> Área Restrita</h4>
                <small>Sistema do Sindicato</small>
            </div>

            <div class="card-body p-4">

                <form method="POST" action="/login">

                    <div class="mb-3">
                        <label>Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="<?= $old['email'] ?? '' ?>" class="form-control">
                        </div>
                        <!-- Erro de campo vazio -->
                        <?php if (isset($error['email'])): ?>
                            <div class="text-danger fw-bold">
                                <?= $error['email'] ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label>Senha</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa fa-lock"></i>
                            </span>
                            <input type="password" name="senha" value="<?= $old['password'] ?? '' ?>" class="form-control">
                            <!-- Erro de campo vazio -->
                        </div>
                        <?php if (isset($error['password'])): ?>
                            <div class="text-danger fw-bold">
                                <?= $error['password'] ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-login">
                            <i class="fa fa-sign-in-alt"></i> Entrar
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>