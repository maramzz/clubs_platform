<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// tous les événements avec le nom du club
$stmt = $cnx->prepare(
    "SELECT e.*, c.nom AS club_nom
     FROM events e
     JOIN clubs c ON e.club_id = c.id
     ORDER BY e.date_debut ASC"
);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <nav class="navbar">
        <a href="../interface/index.php" class="navbar-brand">
            <img src="../logo/img.png" alt="Clubs IIT Logo">Clubs <span>IIT</span>
        </a>
        <div class="navbar-links">
            <a href="../clubs/listClubs.php">Clubs</a>
            <a href="listEvents.php">Événements</a>
            <a href="../search.php">Recherche</a>
            <a href="../auth/profile.php">Mon profil</a>
            <a href="../interface/logout.php" class="btn-logout">
                <img src="../logo/deconnexion.png" alt="Déconnexion">
                Déconnexion
            </a>
        </div>
    </nav>
    <div class="page-wrapper" >
        <a href="../interface/index.php" class="back-link">← Accueil</a>

        <div class="page-header">
            <div class="page-header-content">
                <h1 class="page-header-title">Tous les événements</h1>
                <p class="page-subtitle">Participez aux activités et événements de votre université</p>
            </div>
        </div>
        <?php if ($success === 'event_cree'): ?><div class="alert alert-success">Événement créé.</div><?php endif; ?>
        <?php if ($success === 'event_supprime'): ?><div class="alert alert-success">Événement supprimé.</div><?php endif; ?>
        <?php if ($error === 'non_autorise'): ?><div class="alert alert-danger">Action non autorisée.</div><?php endif; ?>
        <?php if (empty($events)): ?>
            <div class="card">
                <p class="card-text">Aucun événement pour l'instant.</p>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($events as $ev): ?>
                    <div class="card">
                        <span class="card-category">
                            <?= htmlspecialchars($ev['club_nom']) ?>
                        </span>
                        <div class="card-title"><?= htmlspecialchars($ev['titre']) ?></div>
                        <p class="card-meta">📅 <?= date('d/m/Y H:i', strtotime($ev['date_debut'])) ?></p>
                        <p class="card-meta">📍 <?= htmlspecialchars($ev['lieu'] ?? 'Non précisé') ?></p>
                        <div class="action-row">
                            <a href="detailEvent.php?id=<?= $ev['id'] ?>" class="btn btn-secondary btn-sm">Voir détails</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <footer class="site-footer">
        <div class="site-footer-inner">
            <span class="footer-brand">Clubs<span>IIT</span> <span class="footer-separator">|</span> <span class="footer-desc">Plateforme universitaire</span></span>
            <span class="footer-contact">
                Un problème ? Contactez le responsable de votre club ou écrivez-nous à
                <a href="mailto:support@clubsiit.tn">support@clubsiit.tn</a>
            </span>
            <span class="footer-copyright">© <?= date('Y') ?> ClubsIIT</span>
        </div>
    </footer>
</body>

</html>