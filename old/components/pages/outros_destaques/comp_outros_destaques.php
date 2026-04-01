<style>
    @import url('<?php echo $base_css . "outrosDestaques.css"; ?>');
</style>
<?php
require_once $base_properties . 'destaques_properties.php';
?>
<section class="outros-destaques">
    <div class="container">
        <div class="row justify-content-center destaquesComp">
            <?php foreach ($destaques as $index => $destaque): ?>
                <div class="cardOutros card col-auto" data-aos="fade-right" data-aos-delay="<?= 100 + ($index * 200) ?>">
                    <a href="<?= $destaque['link'] ?>" class="outros-destaques-mb">
                        <div class="outros-destaques-icon outros-destaques-icon-acordo">
                            <i class="<?= $destaque['icon'] ?>"></i>
                        </div>
                        <div class="outros-destaques-titulo"><?= $destaque['title'] ?></div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>