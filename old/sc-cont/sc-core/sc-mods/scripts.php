<script src="../../sc-vendors/jquery/jquery-3.5.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script src="../../sc-vendors/metismenu/metisMenu.min.js"></script>
<script src="../../sc-vendors/tags/jquery.tagsinput.min.js"></script>
<script src="../../sc-vendors/calendar/js/pignose.calendar.full.min.js"></script>
<script src="../functions.js"></script>
<script>

	activePage('<?php echo $page_group; ?>','<?php echo $page_menu; ?>','<?php if (isset($_GET["h"])) { echo $_GET["h"]; } ?>');

	$(".close-sidebar-btn").click(function() {
	    var t = $(this).attr("data-class");
	    $(".app-container").toggleClass(t);
	    var n = $(this);
	    n.hasClass("is-active") ? n.removeClass("is-active") : n.addClass("is-active");
	});
	
	$("#metismenu").metisMenu();
	$(".mobile-toggle-nav").click(function() {
		$(".mobile-toggle-nav").toggleClass("is-active");
		$(".app-container").toggleClass("sidebar-mobile-open");
	});
	$(".mobile-toggle-header-nav").click(function() {
		$(".mobile-toggle-header-nav").toggleClass("active");
		$(".app-header__content").toggleClass("header-mobile-open");
	});
	var e = function() {
        document.body.clientWidth < 1250 ? $(".app-container").addClass("closed-sidebar-mobile closed-sidebar") : $(".app-container").removeClass("closed-sidebar-mobile closed-sidebar");
    };
</script>
 <script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.tag-checkbox');
    const hiddenField = document.getElementById('tags_hidden');
    const selectedCount = document.getElementById('selectedCount');
    
    function updateHiddenField() {
        const selectedTags = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);
        
        hiddenField.value = selectedTags.join(',');
        
        // Atualizar contador
        const count = selectedTags.length;
        selectedCount.textContent = count + (count === 1 ? ' selecionada' : ' selecionadas');
        
        // Adicionar efeito visual no contador quando muda
        selectedCount.style.transform = 'scale(1.1)';
        setTimeout(() => {
            selectedCount.style.transform = 'scale(1)';
        }, 150);
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateHiddenField);
    });
    
    // Inicializar o campo hidden e contador
    updateHiddenField();
});
</script>