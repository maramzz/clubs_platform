<?php
session_start();
require_once("../config/connexion.php");

// vérification session
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// tous les clubs avec le nom du responsable
$stmt = $cnx->prepare(
    "SELECT c.*, u.nom AS resp_nom, u.prenom AS resp_prenom
     FROM clubs c
     JOIN users u ON c.responsable_id = u.id
     ORDER BY c.created_at DESC"
);
$stmt->execute();
$clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// clubs ou l'utilisateur a deja envoyé une demande ou est membre
$myStmt = $cnx->prepare("SELECT club_id, status FROM club_members WHERE user_id = :user_id");
$myStmt->execute([':user_id' => $_SESSION['user_id']]);
$myClubsRaw = $myStmt->fetchAll(PDO::FETCH_ASSOC);

//tableau associatif : club_id => status 
$myClubs = [];
foreach ($myClubsRaw as $row) {
    $myClubs[$row['club_id']] = $row['status'];
}

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clubs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="navbar">
        <a href="../interface/index.php" class="navbar-brand">
            <img src="../logo/img.png" alt="Clubs IIT Logo">Clubs <span>IIT</span>
        </a>
        <div class="navbar-links">
            <a href="listClubs.php">Clubs</a>
            <a href="../events/listEvents.php">Événements</a>
            <a href="../search.php">Recherche</a>
            <a href="../auth/profile.php">Mon profil</a>
            <a href="../interface/logout.php" class="btn btn-logout" style="display: flex; align-items: center; gap: 8px;">
                <img src="../logo/deconnexion.png" alt="Déconnexion" style="width: 18px; height: 18px;">
                Déconnexion
            </a>
        </div>
    </nav>

    <div class="page-wrapper">

        <a href="../interface/index.php" class="back-link">← Accueil</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: center;">
                <div>
                   
                    <h1 style="font-size: 2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                        Tous les clubs
                    </h1>
                    <p style="color: #64748b; font-size: 1rem; margin: 0;">Découvrez et rejoignez les clubs de votre université</p>
                </div>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="addClub.php"  class="btn btn-secondary"> <img src="../logo/ajouter.png" alt="Ajouter" style="width: 20px; height: 20px;">Créer un club
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($success === 'demande_envoyee'): ?>
            <div class="alert alert-success">Demande d'adhésion envoyée !</div>
        <?php elseif ($success === 'club_cree'): ?>
            <div class="alert alert-success">Club créé avec succès !</div>
        <?php elseif ($success === 'club_supprime'): ?>
            <div class="alert alert-success">Club supprimé.</div>
        <?php elseif ($success === 'club_quitte'): ?>
            <div class="alert alert-warning">Vous avez quitté le club.</div>
        <?php elseif ($error === 'deja_membre'): ?>
            <div class="alert alert-danger">Vous avez déjà envoyé une demande.</div>
        <?php elseif ($error === 'non_autorise'): ?>
            <div class="alert alert-danger">Action non autorisée.</div>
        <?php endif; ?>

        <?php if (empty($clubs)): ?>
            <div class="card">
                <p class="card-text">Aucun club pour l'instant.</p>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($clubs as $club): ?>
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <?= htmlspecialchars($club['nom']) ?>
                            </div>
                        </div>
                        <p class="card-meta">
                            <?= htmlspecialchars($club['resp_prenom'] . ' ' . $club['resp_nom']) ?>
                        </p>
                        <p class="card-text">
                            <?= htmlspecialchars(mb_strimwidth($club['description'] ?? '', 0, 100, '...')) ?>
                        </p>
                        <div class="action-row">
                            <a href="detailClub.php?id=<?= $club['id'] ?>" class="btn btn-secondary btn-sm">Voir le club</a>

                            <?php if ($club['responsable_id'] == $_SESSION['user_id']): ?>
                                <span class="badge badge-owner">Mon club</span>
                            <?php elseif (!isset($myClubs[$club['id']])): ?>
                                <form action="../controllers/clubController.php" method="POST">
                                    <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                                    <button type="submit" name="joinClub" class="btn btn-primary btn-sm">Rejoindre</button>
                                </form>
                            <?php elseif ($myClubs[$club['id']] === 'accepted'): ?>
                                <span class="badge badge-accepted">✓ Membre</span>
                            <?php elseif ($myClubs[$club['id']] === 'pending'): ?>
                                <span class="badge badge-waiting">En attente</span>
                            <?php elseif ($myClubs[$club['id']] === 'refused'): ?>
                                <span class="badge badge-refused">Refusé</span>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
    <footer style="background:#fff; border-top:1px solid #e5e7eb; margin-top:auto; padding:.9rem 2rem;">
        <div style="max-width:1000px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.5rem;">
            <span style="font-weight:800; color:#1e293b; font-size:.85rem;">Clubs<span style="color:#3b82f6">IIT</span> &nbsp;|&nbsp; <span style="font-weight:400; color:#94a3b8; font-size:.78rem;">Plateforme universitaire</span></span>
            <span style="font-size:.78rem; color:#94a3b8;">
                Un problème ? Contactez le responsable de votre club ou écrivez-nous à
                <a href="mailto:support@clubsiit.tn" style="color:#3b82f6; font-weight:500;">support@clubsiit.tn</a>
            </span>
            <span style="font-size:.75rem; color:#cbd5e0;">© <?= date('Y') ?> ClubsIIT</span>
        </div>
    </footer>
</body>

</html>