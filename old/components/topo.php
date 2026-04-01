<?php
require_once $base . 'content-functions.php';
require_once $base_properties . 'global_properties.php';
require_once $base_properties . 'empresa_properties.php'
?>

<link rel="stylesheet" href="<?= $base_css ?>header.css">
<link rel="stylesheet" href="<?= $base_css; ?>search.css">

<header>
  <section class="logo-header">
    <div class="container containerHeader">
      <div class="d-flex justify-content-between align-items-center flex-lg-nowrap">
        
        <!-- Logo -->
        <a href="<?= $base_url ?>" class="d-flex align-items-center me-4">
          <img src="<?= $logo_empresa ?>" alt="Logo" class="logo me-2">
        </a>

        <!-- Nome -->
        <div class="d-none d-sm-block logo-nome me-auto ms-auto">
          <?= $empresa['nome_completo'] ?>
        </div>

        <!-- Social Media -->
        <div class="d-none d-xxl-block mb-0">
          <?php if (isset($social)) : ?>
            <div class="social-links-header">
              <?php
              foreach ($social['redes'] as $rede) :
              ?>
                <a class="social_a me-2" href="<?= $rede['link']; ?>" target="_blank"><i class="<?= $rede['icon']; ?>"></i></a>
              <?php endforeach ?>
            </div>
          <?php endif ?>
        </div>

        <!-- BOTÃO SEARCH -->
        <button id="btnSearchHeader" class="btn-search-header me-3">
          <i class="<?= $icon['search']; ?>"></i>
        </button>
        <!-- SEARCH BAR OCULTA -->
        <div id="searchHeaderBox" class="me-3 mt-0">
          <form action="<?= $base_url ?>busca" method="GET" class="search-header-form">

            <input name="q" type="search" placeholder="<?= $text['search']; ?>" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">

            <button type="submit" class="btn-search-submit">
              <i class="<?= $icon['search']; ?>"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
  <section class="navbarHeader">
    <div class="me-3">
      <div class="d-flex justify-content-between align-items-center flex-wrap flex-lg-nowrap">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg pt-2 flex-grow-1">
          <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto me-auto">
              <?php foreach ($moduleTitles as $menuItens) : //Itera o array
              ?>
                <!-- 
                Verifica se existe um tipo e se ele é dropdown 
                para criar a estrutura
                -->
                <?php if (isset($menuItens['type']) && ($menuItens['type'] === 'dropdown')): ?>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                      <?= $menuItens['title'] ?>
                    </a>
                    <ul class="dropdown-menu">
                      <?php
                      /* 
                    Utiliza loop while + $i para criar de maneira automática
                    as "opções" do menu
                    */
                      $i = 1;
                      while (isset($menuItens['subtitle_' . $i])) :
                        $subtitle = $menuItens['subtitle_' . $i];
                        $link = $menuItens['link_' . $i] ?? '#'; // Usa '#' se o link não existir
                        $icone = $menuItens['icon_' . $i] ?? '';
                      ?>
                        <li>
                          <a class="dropdown-item" href="<?= $link ?>">
                            <?= $icone ?>
                            <?= $subtitle ?>
                          </a>
                        </li>
                      <?php
                        $i++;
                      endwhile
                      ?>
                    </ul>
                  </li>
                <?php elseif (isset($menuItens['type']) && ($menuItens['type'] === 'navitem')): ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= $menuItens['link_1'] ?>"><?= $menuItens['subtitle_1']; ?></a>
                  </li>
                <?php endif ?>
              <?php endforeach; ?>
            </ul>
          </div>

          <!-- Toggler Mobile -->
          <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" id="navbarToggler">
            <span class="<?php echo $icon['toggler_down']; ?>" id="togglerIcon"></span>
          </button>
        </nav>

      </div>
    </div>
  </section>
</header>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const navbarToggler = document.getElementById('navbarToggler');
    const target = document.querySelector(navbarToggler.getAttribute('data-bs-target'));
    const icon = document.getElementById('togglerIcon');

    // Verificação reforçada do estado inicial
    const checkState = () => {
      const isExpanded = navbarToggler.getAttribute('aria-expanded') === 'true';
      icon.className = isExpanded ?
        '<?php echo $icon['toggler_up']; ?>' :
        '<?php echo $icon['toggler_down']; ?>';
    };

    // Verificação inicial dupla (timeout para garantir)
    checkState();
    setTimeout(checkState, 100);

    // Eventos do Bootstrap
    target.addEventListener('show.bs.collapse', checkState);
    target.addEventListener('hide.bs.collapse', checkState);

    // Click como fallback
    navbarToggler.addEventListener('click', function() {
      setTimeout(checkState, 50);
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {

    const btn = document.getElementById("btnSearchHeader");
    const box = document.getElementById("searchHeaderBox");

    btn.addEventListener("click", function(e) {
      e.stopPropagation();

      if (box.style.display === "block") {
        box.style.display = "none";
      } else {
        box.style.display = "block";
      }
    });

    document.addEventListener("click", function() {
      box.style.display = "none";
    });

    box.addEventListener("click", function(e) {
      e.stopPropagation();
    });

  });
</script>