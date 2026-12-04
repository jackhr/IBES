<?php
/*
 * The hCaptcha box on the contact and taxi forms (config captcha; HCAPTCHA_SITE_KEY in .env). Nothing is shown when
 * captcha is off. hCaptcha's script (loaded by the page, see captcha_script()) fills the box and calls
 * window.captchaDone / window.captchaExpired in public/assets/js/site.js.
 */
if (!captcha_enabled()) {
    return;
}
?>
<div class="captcha-widget captcha-widget--hcaptcha"><div class="h-captcha" data-sitekey="<?= e(Core\Config::get('captcha.site_key')) ?>" data-callback="captchaDone" data-expired-callback="captchaExpired" data-error-callback="captchaExpired"></div></div>
