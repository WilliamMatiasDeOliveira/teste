<div class="text-center">
    <div class="mb-3">
        <label class="form-label d-block"><?= $text['captcha']; ?></label>

        <img src="<?= $base_forms_url ?>captcha_img.php" id="imgCaptcha" style="border:1px solid #ccc; height:5rem;">

        <br>

        <a href="#" onclick="document.getElementById('imgCaptcha').src='<?= $base_forms_url ?>captcha_img.php?'+Math.random(); return false;">
            Atualizar código
        </a>

        <br><br>

        <input type="text"
            class="form-control captchaInput d-inline-block w-auto" id="captcha" name="captcha" maxlength="6"
            placeholder="<?=  $text['captcha_place'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary px-5">
        <?= $button_text['send']; ?>
    </button>
</div>