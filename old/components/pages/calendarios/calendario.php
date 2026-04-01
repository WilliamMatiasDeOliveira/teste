<?php
ob_start("ob_gzhandler");
include_once("../../../content-data.php");

$html_title = 'Eventos';
$pagina     = 'Eventos';
require_once $base_components . 'header.php';
?>

<style>
    @import url('<?php echo $base_css ?>eventos.css');
</style>

<main class="margin-layout">
    <div class="calendar-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="calendar-header">
                        <h1 class="page-titulo"><?php echo $html_title ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $eventos = $conn->getEventosCalendario(7); // buscar posts da categoria 7
    ?>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <div id="calendar"></div>

    <div id="eventDetails">
        <h2 id="eventDate"></h2>
        <p id="eventDescription"></p>
    </div>
</main>
<link rel="stylesheet" href="<?php echo $base_css ?>eventos.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales-all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var allEvents = <?php echo json_encode($eventos); ?>;

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'pt-br',
            buttonText: {
                today: 'Hoje',
                month: 'Mês',
                week: 'Semana',
                day: 'Dia'
            },
            events: allEvents.map(event => ({
                title: event.title,
                start: event.start, // Usa o campo no formato YYYY-MM-DD
                dateBr: event.dateBr, // Mantém o formato BR para exibição
                hour: event.hour,
                description: event.description
            })),

            dateClick: function(info) {
                const clickedDate = info.dateStr; // Formato "YYYY-MM-DD"

                // Limpa destaque anterior
                document.querySelectorAll('.fc-daygrid-day').forEach(day => {
                    day.classList.remove('clicked-day');
                });

                // Aplica destaque ao novo dia
                const clickedCell = document.querySelector(`.fc-daygrid-day[data-date="${clickedDate}"]`);
                if (clickedCell) {
                    clickedCell.classList.add('clicked-day');
                }

                // Filtra eventos do dia
                const eventosDoDia = allEvents.filter(ev => ev.start === clickedDate);

                if (eventosDoDia.length === 0) {
                    document.getElementById('eventDetails').style.display = 'none';
                    return;
                }

                // Monta HTML dos eventos
                let html = '';
                eventosDoDia.forEach(ev => {
                    html += `
                    <div class="evento">
                        <p><span class='titulo'>Evento: </span>${ev.title}</p>
                        <p><span class='horario'>Horário: </span>${ev.hour}</p>
                        <p><span class='desc'>Descrição: </span>${ev.description}</p>
                    </div>
                `;
                });

                // Atualiza conteúdo na página
                document.getElementById('eventDate').innerText = eventosDoDia[0].dateBr;
                document.getElementById('eventDescription').innerHTML = html;
                document.getElementById('eventDetails').style.display = 'block';
            }
        });

        calendar.render();
    });
</script>