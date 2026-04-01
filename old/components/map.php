<style>
    @import url('<?= $base_assets_url ?>css/style.css');


    .map-wrapper {
        margin-bottom: 0 !important;
        margin-top: 0 !important;
    }

    .map-responsive {
        position: relative;
        padding-bottom: 18%;
        height: 0;
        overflow: hidden;
        width: 99.4vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        margin-bottom: calc(-1 * 4rem)
    }


    .map-responsive iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    @media (max-width: 992px) {N
        .map-responsive {
            margin-bottom: calc(-1 * 3rem)
        }
    }

    @media (max-width: 768px) {
        .map-responsive {
            padding-bottom: 35%;
            margin-bottom: calc(-1 * 2rem)
        }
    }

    @media (max-width: 576px) {
        .map-responsive {
            padding-bottom: 50%;
            margin-bottom: calc(-1 * 0.5rem)
        }
    }
</style>

<div class="map-wrapper">
    <div class="map-responsive">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3730.4254606604895!2d-51.696799899999995!3d-20.7740686!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x949098892bed0dc9%3A0x77fd2c72fd7939b2!2sSINTIESPAV-MS!5e0!3m2!1spt-BR!2sbr!4v1774635414912!5m2!1spt-BR!2sbr"
            allowfullscreen
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>