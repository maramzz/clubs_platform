<?php
$basePath = $basePath ?? '.';
?>
<footer class="site-footer">
    <div class="site-footer-inner">
        <span class="footer-brand">Clubs<span>IIT</span> <span class="footer-separator">|</span> <span class="footer-desc">Plateforme universitaire</span></span>
        <span class="footer-contact">
            Un problème ? Contactez le responsable de votre club ou écrire à
            <a href="mailto:<?= h(SUPPORT_EMAIL) ?>"><?= h(SUPPORT_EMAIL) ?></a>
        </span>
        <span class="footer-copyright">© <?= date('Y') ?> ClubsIIT</span>
    </div>
</footer>
