<script>
    const urlHome = "<?php echo $base_url; ?>index.php";
    let countdown = 5; // segundos

    // Atualizar o contador na tela
    const countdownElement = document.getElementById('countdown');
    if (countdownElement) {
        countdownElement.innerText = countdown;
        const interval = setInterval(() => {
            countdown--;
            countdownElement.innerText = countdown;
            if (countdown <= 0) {
                clearInterval(interval);
                window.location.href = urlHome;
            }
        }, 1000);
    } else {
        // Se não existir o elemento, redireciona direto em 3s (fallback)
        setTimeout(() => {
            window.location.href = urlHome;
        }, countdown * 1000);
    }
</script>