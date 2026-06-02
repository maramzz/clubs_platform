<?php
$basePath = $basePath ?? '.';
?>
<nav class="navbar">
    <a href="<?= h($basePath) ?>/interface/index.php" class="navbar-brand">
        <img src="<?= h($basePath) ?>/logo/img.png" alt="Clubs IIT Logo">
        Clubs <span>IIT</span>
    </a>
    <div class="navbar-links">
        <a href="<?= h($basePath) ?>/clubs/listClubs.php">Clubs</a>
        <a href="<?= h($basePath) ?>/events/listEvents.php">Événements</a>
        <a href="<?= h($basePath) ?>/search.php">Recherche</a>
        <?php if (isLoggedIn()): ?>
            <a href="<?= h($basePath) ?>/auth/profile.php">Mon profil</a>
            <a href="<?= h($basePath) ?>/interface/logout.php" class="btn btn-logout">
                <img src="<?= h($basePath) ?>/logo/deconnexion.png" alt="Déconnexion">
                Déconnexion
            </a>
        <?php else: ?>
            <a href="<?= h($basePath) ?>/auth/login.php">Connexion</a>
            <a href="<?= h($basePath) ?>/auth/register.php" class="btn btn-primary">S'inscrire</a>
        <?php endif; ?>
    </div>
</nav>
