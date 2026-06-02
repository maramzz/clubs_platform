<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$club_id = (int) ($_GET['club_id'] ?? 0);

// vérifier que ce club appartient à l'admin connecté
$check = $cnx->prepare("SELECT id FROM clubs WHERE id = :id AND responsable_id = :user_id");
$check->execute([':id' => $club_id, ':user_id' => $_SESSION['user_id']]);
if (!$check->fetch()) {
    header("Location: ../clubs/listClubs.php?error=non_autorise");
    exit();
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un événement — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <nav class="navbar">
        <a class="navbar-brand" href="../interface/index.php">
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
    <div class="page-wrapper">
        <a href="../clubs/detailClub.php?id=<?= $club_id ?>" class="back-link">← Retour au club</a>

        <div class="page-header page-header-centered">
            <div class="page-header-content">
                <h1 class="page-header-title">Créer un événement</h1>
                <p class="page-subtitle">Planifiez un nouvel événement pour votre club</p>
            </div>
        </div>

        <?php if ($error === 'champs_vides'): ?><div class="alert alert-danger">Remplissez tous les champs obligatoires.</div><?php endif; ?>
        <?php if ($error === 'date_invalide'): ?><div class="alert alert-danger">La date de fin doit être après la date de début.</div><?php endif; ?>

        <div class="form-card">
            <form action="../controllers/eventController.php" method="POST">
            <input type="hidden" name="club_id" value="<?= $club_id ?>">
            <div class="field"><label>Titre *</label><input type="text" name="titre" required></div>
            <div class="field"><label>Description</label><textarea name="description" rows="3"></textarea></div>
            <div class="field"><label>Date de début *</label><input type="datetime-local" name="date_debut" required></div>
            <div class="field"><label>Date de fin *</label><input type="datetime-local" name="date_fin" required></div>
            <div class="field"><label>Lieu</label><input type="text" name="lieu" placeholder="Ex : Salle A101"></div>
            <button type="submit" name="addEvent" class="btn btn-primary btn-block">Créer l'événement</button>
            </form>
        </div>
    </div>

</body>

</html>