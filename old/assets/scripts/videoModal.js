document.addEventListener("DOMContentLoaded", function () {
    // Modal de vídeo
    const videoModal = new bootstrap.Modal(document.getElementById("videoModal"));
    /* const videoModalTitle = document.getElementById("videoModalTitle"); */
    const videoModalFrame = document.getElementById("videoModalFrame");

    // Clique no vídeo thumbnail
    document.querySelectorAll(".video-thumbnail-wrapper").forEach((wrapper) => {
        wrapper.addEventListener("click", function () {
            const embedCode = this.getAttribute("data-embed");
            /* const videoTitle = this.getAttribute("data-title"); */

            // Extrair o src do embed
            const srcMatch = embedCode.match(/src="([^"]*)"/) || embedCode.match(/src='([^']*)'/);
            if (srcMatch && srcMatch[1]) {
                /* videoModalTitle.textContent = videoTitle; */

                // Limpar parâmetros problemáticos e adicionar autoplay
                let videoUrl = srcMatch[1];
                videoUrl = videoUrl.replace(/(\?|&)autoplay=[^&]*/, "");
                videoUrl += (videoUrl.includes("?") ? "&" : "?") + "autoplay=1";

                videoModalFrame.src = videoUrl;
                videoModal.show();
            }
        });
    });

    // Limpar o iframe quando o modal for fechado
    document.getElementById("videoModal").addEventListener("hidden.bs.modal", function () {
        videoModalFrame.src = "";
    });
});
