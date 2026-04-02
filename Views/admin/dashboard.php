
<?php
if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
} else {
    header("Location: /sc-cont");
    exit;
}
?>


    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            height: 100vh;
            background-color: #b71c1c;
            color: white;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 15px;
        }

        .sidebar a:hover {
            background-color: #8e0000;
        }

        .topbar {
            background-color: white;
            border-bottom: 1px solid #ddd;
            padding: 10px;
        }

        .card-dashboard {
            border-left: 5px solid #b71c1c;
        }
    </style>


<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-0">
            <h4 class="text-center py-3">Admin</h4>
            <a href="/admin/dashboard"><i class="fa fa-chart-line"></i> Dashboard</a>
            <a href="#"><i class="fa fa-newspaper"></i>Home</a>
            <a href="#"><i class="fa fa-calendar"></i> Eventos</a>
            <a href="#"><i class="fa fa-image"></i> Galeria</a>
            <a href="#"><i class="fa fa-users"></i> Usuários</a>
            <a href="/admin/logout"><i class="fa fa-sign-out"></i> Sair</a>
        </div>

        <!-- CONTEÚDO -->
        <div class="col-md-10 p-0">

            <!-- TOPBAR -->
            <div class="topbar">
                <h5>Dashboard do Sistema</h5>
            </div>

            <!-- CARDS -->
            <div class="container mt-4">
                <div class="row">

                    <div class="col-md-4">
                        <div class="card card-dashboard shadow">
                            <div class="card-body">
                                <h5><i class="fa fa-newspaper"></i> Notícias</h5>
                                <h2>10</h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-dashboard shadow">
                            <div class="card-body">
                                <h5><i class="fa fa-calendar"></i> Eventos</h5>
                                <h2>5</h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-dashboard shadow">
                            <div class="card-body">
                                <h5><i class="fa fa-image"></i> Fotos</h5>
                                <h2>30</h2>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- TABELA NOTÍCIAS -->
            <div class="container mt-5">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        Lista de Notícias
                        <button class="btn btn-light btn-sm float-end">
                            Nova Notícia
                        </button>
                    </div>

                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Nova convenção coletiva</td>
                                    <td>01/04/2026</td>
                                    <td>
                                        <button class="btn btn-primary btn-sm">Editar</button>
                                        <button class="btn btn-danger btn-sm">Excluir</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
