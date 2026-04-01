<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"
    integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoFkCBLFz/3fN4atlPocNHN0H+1jEN7tR+IxhVf5z5a5gWz" crossorigin="anonymous"></script>

<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        offset: 200,
        duration: 600,
        easing: 'ease-in-sine',
        /* disable: 'mobile' */
    });

    $(document).ready(function() {
        $('#nav-burg').click(function() {
            $(this).toggleClass('open');
        });

        $(window).scroll(function() {
            var scroll = $(window).scrollTop();
            if (scroll < 100) {
                $('.pagina-scroll').hide(300);
            } else {
                $('.pagina-scroll').show(300);
            }
        });

        $('.menu-effect').mouseover(function() {
            $('.menu-animate').addClass('animate__animated animate__zoomIn animate__faster');
        });
    });

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

<script>
    document.querySelectorAll("table").forEach(table => {
        const rows = table.querySelectorAll("tr");

        // precisa ter pelo menos 2 linhas (imagem + texto)
        if (rows.length < 2) return;

        const firstRow = rows[0].querySelectorAll("td");
        const secondRow = rows[1].querySelectorAll("td");

        // cria container
        const container = document.createElement("div");
        container.classList.add("cards-table-container");

        firstRow.forEach((td, index) => {
            const card = document.createElement("div");
            card.classList.add("card-tiny");

            // imagem
            const img = td.innerHTML;

            // texto
            const text = secondRow[index] ? secondRow[index].innerHTML : "";

            card.innerHTML = `
      <div class="card-table-img">${img}</div>
      <div class="card-table-text">${text}</div>
    `;

            container.appendChild(card);
        });

        table.replaceWith(container);
    });
</script>

<?php function convertEmbedToThumbnail($embed)
{
    // YouTube
    if (strpos($embed, 'youtube.com') !== false || strpos($embed, 'youtu.be') !== false) {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $embed, $matches);
        if (isset($matches[1])) {
            return '<iframe class="video-thumbnail" src="https://www.youtube.com/embed/' . $matches[1] . '?autoplay=0&controls=0&showinfo=0&rel=0&mute=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
        }
    }
    // Vimeo
    elseif (strpos($embed, 'vimeo.com') !== false) {
        preg_match('/vimeo\.com\/([0-9]+)/', $embed, $matches);
        if (isset($matches[1])) {
            return '<iframe class="video-thumbnail" src="https://player.vimeo.com/video/' . $matches[1] . '?autoplay=0&title=0&byline=0&portrait=0&muted=1" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>';
        }
    }
    // Outros (desativa autoplay)
    return preg_replace('/(autoplay=)(?:1|true)/i', '$10', $embed);
}
?>

<?php
// baguetteBox (galeria lightbox)
if (isset($match[1]) && !empty($match[1])): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.8.1/baguetteBox.min.js"></script>
    <script>
        baguetteBox.run('.tz-gallery');
    </script>
<?php endif; ?>

<?php
// Scripts específicos para a página "5"
if (isset($_GET["p"]) && $_GET["p"] === "5"): ?>
    <!-- jQuery Mask + Validate -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.8/jquery.mask.min.js"
        integrity="sha512-hAJgR+pK6+s492clbGlnrRnt2J1CJK6kZ82FZy08tm6XG2Xl/ex9oVZLE6Krz+W+Iv4Gsr8U2mGMdh0ckRH61Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
        integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"
        integrity="sha512-6S5LYNn3ZJCIm0f9L6BCerqFlQ4f5MwNKq+EthDXabtaJvg3TuFLhpno9pcm+5Ynm6jdA9xfpQoMz2fcjVMk9g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/localization/messages_pt_BR.min.js"
        integrity="sha512-PHX1u45elKeOnEy2N3H1tVwyKDD8EQtnmNqNQ8LfMXj09a+JjfX9wWSwr61nvRzJZsLt1/YRkhUyJmv/sbRuCA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $("#form-associe").validate({
            invalidHandler: function(event, validator) {
                $(validator.currentForm).addClass('was-validated');
            },
            errorPlacement: function(error, element) {
                if (element.is('select')) {
                    error.insertAfter(element.next());
                } else if (element.is('input[type="radio"]')) {
                    error.appendTo(element.parent().parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });
    </script>
<?php endif; ?>