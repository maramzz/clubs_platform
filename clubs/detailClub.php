<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$club_id = (int) ($_GET['id'] ?? 0);
if ($club_id === 0) {
    header("Location: listClubs.php");
    exit();
}

$stmt = $cnx->prepare(
    "SELECT c.*, u.nom AS resp_nom, u.prenom AS resp_prenom
     FROM clubs c JOIN users u ON c.responsable_id = u.id
     WHERE c.id = :id"
);
$stmt->execute([':id' => $club_id]);
$club = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$club) {
    header("Location: listClubs.php");
    exit();
}

$membersStmt = $cnx->prepare(
    "SELECT u.nom, u.prenom FROM club_members cm
     JOIN users u ON cm.user_id = u.id
     WHERE cm.club_id = :club_id AND cm.status = 'accepte'"
);
$membersStmt->execute([':club_id' => $club_id]);
$members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);

$myStatusStmt = $cnx->prepare(
    "SELECT status FROM club_members WHERE club_id = :club_id AND user_id = :user_id"
);
$myStatusStmt->execute([':club_id' => $club_id, ':user_id' => $_SESSION['user_id']]);
$myStatus = $myStatusStmt->fetchColumn();

$eventsStmt = $cnx->prepare(
    "SELECT * FROM events WHERE club_id = :club_id ORDER BY date_debut ASC"
);
$eventsStmt->execute([':club_id' => $club_id]);
$events = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
$isResponsable = ($_SESSION['user_id'] == $club['responsable_id']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($club['nom']) ?> — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="navbar">
        <a class="navbar-brand" href="../interface/index.php">
            <img src="../logo/img.png" alt="Clubs IIT Logo">Clubs <span>IIT</span></a>
        <div class="navbar-links">
            <a href="listClubs.php">Clubs</a>
            <a href="../events/listEvents.php">Événements</a>
            <a href="../search.php">Recherche</a>
            <a href="../auth/profile.php">Mon profil</a>
            <a href="../interface/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="page-wrapper">

        <a href="listClubs.php" class="back-link">← Retour aux clubs</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 3rem 2.5rem; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
                <h1 style="font-size: 2.2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Détails du club
                </h1>
                <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Découvrez les informations et activités de ce club</p>
            </div>
        </div>

        <?php if ($success === 'club_modifie'): ?>
            <div class="alert alert-success">Club modifié avec succès.</div>
        <?php endif; ?>
        <?php if ($error === 'non_autorise'): ?>
            <div class="alert alert-danger">Action non autorisée.</div>
        <?php endif; ?>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem">
                <div>
                    <div class="card-title" style="font-size:1.3rem"><?= htmlspecialchars($club['nom']) ?></div>
                    <p class="card-meta">
                        Responsable : <?= htmlspecialchars($club['resp_prenom'] . ' ' . $club['resp_nom']) ?>
                    </p>
                </div>
                <?php if ($isResponsable): ?>
                    <div class="action-row">
                        <a href="editClub.php?id=<?= $club_id ?>" class="btn btn-secondary btn-sm">Modifier</a>
                        <form action="../controllers/clubController.php" method="POST">
                            <input type="hidden" name="club_id" value="<?= $club_id ?>">
                            <button type="submit" name="deleteClub" class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer ce club ?')">Supprimer</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            <hr class="divider">

            <!-- Club Stats Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">👥</div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.5rem;">Membres</div>
                    <div style="color: #64748b; font-size: 0.9rem;">
                        <?= count($members) ?> membre(s)
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📅</div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.5rem;">Événements</div>
                    <div style="color: #64748b; font-size: 0.9rem;">
                        <?= count($events) ?> événement(s)
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏆</div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.5rem;">Statut</div>
                    <div style="color: #64748b; font-size: 0.9rem;">
                        <?php if ($isResponsable): ?>
                            Responsable
                        <?php elseif ($myStatus === 'accepte'): ?>
                            Membre actif
                        <?php elseif ($myStatus === 'en_attente'): ?>
                            En attente
                        <?php else: ?>
                            Non membre
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($club['description'])): ?>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 1rem;">À propos du club</div>
                    <div style="color: #64748b; line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($club['description'])) ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="action-row">
                <?php if ($isResponsable): ?>
                    <a href="../members/approveMembers.php?club_id=<?= $club_id ?>" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600;">
                        Gérer les demandes d'adhésion
                    </a>
                <?php elseif ($myStatus === 'accepte'): ?>
                    <span class="badge badge-accepted" style="background: #10b981; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600;">✓ Vous êtes membre</span>
                    <form action="../controllers/clubController.php" method="POST">
                        <input type="hidden" name="club_id" value="<?= $club_id ?>">
                        <button type="submit" name="leaveClub" class="btn btn-danger btn-sm"
                            onclick="return confirm('Quitter ce club ?')">Quitter le club</button>
                    </form>
                <?php elseif ($myStatus === 'en_attente'): ?>
                    <span class="badge badge-waiting" style="background: #f59e0b; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600;">⏳ Demande en attente</span>
                <?php elseif ($myStatus === 'refuse'): ?>
                    <span class="badge badge-refused" style="background: #ef4444; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600;">✗ Demande refusée</span>
                <?php else: ?>
                    <form action="../controllers/clubController.php" method="POST">
                        <input type="hidden" name="club_id" value="<?= $club_id ?>">
                        <button type="submit" name="joinClub" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600;">
                            Rejoindre ce club
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Membres -->
        <p class="section-title">Membres acceptés (<?= count($members) ?>)</p>
        <div class="card">
            <?php if (empty($members)): ?>
                <p class="card-text">Aucun membre pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($members as $m): ?>
                    <div style="padding:.5rem 0; border-bottom:1px solid #e2e8f0; font-size:.9rem">
                        👤 <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Événements -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:1.5rem">
            <p class="section-title" style="margin-top:0">Événements (<?= count($events) ?>)</p>
            <?php if ($isResponsable): ?>
                <a href="../events/addEvent.php?club_id=<?= $club_id ?>" class="btn btn-secondary">
                    <img src="../logo/ajouter.png" alt="Ajouter" style="width: 20px; height: 20px;">
                    Ajouter un événement
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($events)): ?>
            <div class="card">
                <p class="card-text">Aucun événement pour l'instant.</p>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($events as $ev): ?>
                    <div class="card">
                        <div class="card-title"><?= htmlspecialchars($ev['titre']) ?></div>
                        <p class="card-meta">📅 <?= date('d/m/Y H:i', strtotime($ev['date_debut'])) ?></p>
                        <p class="card-meta">📍 <?= htmlspecialchars($ev['lieu'] ?? 'Non précisé') ?></p>
                        <div class="action-row">
                            <a href="../events/detailEvent.php?id=<?= $ev['id'] ?>" class="btn btn-secondary btn-sm">
                                Voir détails
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>