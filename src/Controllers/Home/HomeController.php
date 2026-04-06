<?php
declare(strict_types=1);

namespace App\Controllers\Home;

use App\Controllers\Controller;
use App\Models\AdminSlide;

class HomeController extends Controller{
    public function index(): void
    {
        $this->middlewareGuest();
        $slides = new AdminSlide();
        $slides = $slides->all();
        $_SESSION['slides'] = $slides;
        $this->createLayout("site/home", "Home");
    }

    public function historia(): void { $this->createLayout("site/historia", "História"); }
    public function diretoria(): void { $this->createLayout("site/diretoria", "Diretoria"); }
    public function sede(): void { $this->createLayout("site/sede", "Sede"); }
    public function acordos(): void { $this->createLayout("site/acordos", "Acordos e Convenções"); }
    public function convenios(): void { $this->createLayout("site/convenios", "Convênios"); }
    public function homologacao(): void { $this->createLayout("site/homologacao", "Homologação"); }
    public function noticias(): void { $this->createLayout("site/noticias", "Notícias"); }
    public function informativo(): void { $this->createLayout("site/informativo", "Informativo"); }
    public function eventos(): void { $this->createLayout("site/eventos", "Eventos"); }
    public function fotos(): void { $this->createLayout("site/fotos", "Fotos"); }
    public function videos(): void { $this->createLayout("site/videos", "Vídeos"); }
    public function associe(): void { $this->createLayout("site/associe", "Associe-se"); }
    public function contato(): void { $this->createLayout("site/contato", "Contato"); }
    public function denuncie(): void { $this->createLayout("site/denuncie", "Denuncie"); }
}