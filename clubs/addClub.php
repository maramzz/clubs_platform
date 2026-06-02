<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: listClubs.php?error=non_autorise");
    exit();
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un club </title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="navbar">

        <a class="navbar-brand" href="../interface/index.php"><img src="../logo/img.png" alt="Clubs IIT Logo">Clubs <span>IIT</span></a>
        <div class="navbar-links">
            <a href="listClubs.php">Clubs</a>
            <a href="../events/listEvents.php">Événements</a>
            <a href="../search.php">Recherche</a>
            <a href="../auth/profile.php">Mon profil</a>
            <a href="../interface/logout.php" class="btn-logout">
                <img src="../logo/deconnexion.png" alt="Déconnexion">
                Déconnexion
            </a>
        </div>
    </nav>

    <div class="page-wrapper">
        <a href="listClubs.php" class="back-link">← Retour aux clubs</a>

        <div class="page-header page-header-centered">
            <div class="page-header-content">
                <h1 class="page-header-title">Créer un club</h1>
                <p class="page-subtitle">Ajoutez un nouveau club à la plateforme</p>
            </div>
        </div>

        <?php if ($error === 'nom_vide'): ?>
            <div class="alert alert-danger">Le nom du club est obligatoire.</div>
        <?php endif; ?>

        <div class="form-card">
            <form action="../controllers/clubController.php" method="POST">
            <div class="field">
                <label>Nom du club *</label>
                <input type="text" name="nom" placeholder="Ex : Club Robotique" required>
            </div>
            <div class="field">
                <label>Description</label>
                <textarea name="description" placeholder="Décrivez les activités du club..."></textarea>
            </div>
            <button type="submit" name="addClub" class="btn btn-primary btn-block">Créer le club</button>
            </form>
        </div>
    </div>

</body>

</html>