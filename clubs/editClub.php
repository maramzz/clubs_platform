<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$club_id = (int) ($_GET['id'] ?? 0);

// récupérer le club et vérifier que c'est le responsable
$stmt = $cnx->prepare("SELECT * FROM clubs WHERE id = :id AND responsable_id = :user_id");
$stmt->execute([':id' => $club_id, ':user_id' => $_SESSION['user_id']]);
$club = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$club) {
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
    <title>Modifier le club</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="navbar">
        <a class="navbar-brand" href="../interface/index.php">
            <img src="../logo/img.png" alt="Clubs IIT Logo">Clubs <span>IIT</span>
        </a>
        <div class="navbar-links">
            <a href="listClubs.php">Clubs</a>
            <a href="../events/listEvents.php">Événements</a>
            <a href="../search.php">Recherche</a>
            <a href="../auth/profile.php">Mon profil</a>
            <a href="../interface/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="page-wrapper">

        <a href="detailClub.php?id=<?= $club_id ?>" class="back-link">← Retour au club</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 3rem 2.5rem; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
               
                <h1 style="font-size: 2.2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Modifier le club
                </h1>
                <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Mettez à jour les informations de votre club</p>
            </div>
        </div>

        <?php if ($error === 'nom_vide'): ?>
            <div class="alert alert-danger">Le nom est obligatoire.</div>
        <?php endif; ?>

        <div class="form-card">
            <form action="../controllers/clubController.php" method="POST">
                <input type="hidden" name="club_id" value="<?= $club_id ?>">

                <div class="field">
                    <label>Nom du club</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($club['nom']) ?>" required>
                </div>

                <div class="field">
                    <label>Description</label>
                    <textarea name="description" rows="4"><?= htmlspecialchars($club['description'] ?? '') ?></textarea>
                </div>

                <button type="submit" name="editClub" class="btn btn-primary btn-block">Enregistrer les modifications</button>
            </form>
        </div>
    </div>

</body>

</html>