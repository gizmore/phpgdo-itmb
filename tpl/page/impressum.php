<?php
declare(strict_types=1);

use GDO\ITMB\Module_ITMB;

$logo = Module_ITMB::instance()->wwwPath('img/logo2021.jpg');
?>
<section class="itmb-impressum">
    <h1><?=html(t('impressum'))?></h1>
    <div class="itmb-impressum-details">
        <img src="<?=html($logo)?>" width="128" height="126" alt="IT Multiservice Busch">
        <address>
            <a href="https://itmb.busch-peine.de/">IT Multiservice Busch</a><br>
            Christian Busch<br>
            Am Bauhof 15<br>
            31224 Peine<br>
            <?=html(t('itmb_impressum_region'))?><br>
            <?=html(t('itmb_impressum_country'))?>
            <hr>
            gizmore [at] mira-gpt [dot] org<br>
            0 0 4 9 176 - 59 59 88 44
        </address>
    </div>
</section>
