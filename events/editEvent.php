<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$event_id = (int) ($_GET['id'] ?? 0);

// récupérer l'événement et vérifier que c'est le responsable du club
$stmt = $cnx->prepare(
    "SELECT e.* FROM events e
     JOIN clubs c ON e.club_id = c.id
     WHERE e.id = :id AND c.responsable_id = :user_id"
);
$stmt->execute([':id' => $event_id, ':user_id' => $_SESSION['user_id']]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    header("Location: listEvents.php?error=non_autorise");
    exit();
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'événement — ClubsIIT</title>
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
            <a href="../interface/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>
    <div class="page-wrapper">
        <a href="detailEvent.php?id=<?= $event_id ?>" class="back-link">← Retour</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 3rem 2.5rem; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
               
                <h1 style="font-size: 2.2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Modifier l'événement
                </h1>
                <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Mettez à jour les informations de votre événement</p>
            </div>
        </div>

        <?php if ($error === 'champs_vides'): ?>
            <div class="alert alert-danger">Remplissez tous les champs obligatoires.</div>
        <?php endif; ?>

        <div class="form-card">
            <form action="../controllers/eventController.php" method="POST">
                <input type="hidden" name="event_id" value="<?= $event_id ?>">
                <div class="field"><label>Titre *</label>
                    <input type="text" name="titre" value="<?= htmlspecialchars($event['titre']) ?>" required>
                </div>
                <div class="field"><label>Description</label>
                    <textarea name="description" rows="3"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
                </div>
                <div class="field"><label>Date de début *</label>
                    <input type="datetime-local" name="date_debut"
                        value="<?= date('Y-m-d\TH:i', strtotime($event['date_debut'])) ?>" required>
                </div>
                <div class="field"><label>Date de fin *</label>
                    <input type="datetime-local" name="date_fin"
                        value="<?= date('Y-m-d\TH:i', strtotime($event['date_fin'])) ?>" required>
                </div>
                <div class="field"><label>Lieu</label>
                    <input type="text" name="lieu" value="<?= htmlspecialchars($event['lieu'] ?? '') ?>">
                </div>
                <button type="submit" name="editEvent" class="btn btn-primary btn-block">Enregistrer</button>
            </form>
        </div>
    </div>
</body>

</html>