<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$event_id = (int) ($_GET['id'] ?? 0);
if ($event_id === 0) {
    header("Location: listEvents.php");
    exit();
}

//info de l'évenement
$stmt = $cnx->prepare(
    "SELECT e.*, c.nom AS club_nom, c.responsable_id
     FROM events e
     JOIN clubs c ON e.club_id = c.id
     WHERE e.id = :id"
);
$stmt->execute([':id' => $event_id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    header("Location: listEvents.php");
    exit();
}

// participants
$partStmt = $cnx->prepare(
    "SELECT u.nom, u.prenom FROM event_participants ep
     JOIN users u ON ep.user_id = u.id
     WHERE ep.event_id = :event_id"
);
$partStmt->execute([':event_id' => $event_id]);
$participants = $partStmt->fetchAll(PDO::FETCH_ASSOC);

//est ce que l'utilisateur est déja inscrit?
$myRegStmt = $cnx->prepare(
    "SELECT id FROM event_participants WHERE event_id = :event_id AND user_id = :user_id"
);
$myRegStmt->execute([':event_id' => $event_id, ':user_id' => $_SESSION['user_id']]);
$isRegistered = $myRegStmt->fetch();

$isResponsable = ($_SESSION['user_id'] == $event['responsable_id']);
$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// Determine event status
$now = new DateTime();
$startDate = new DateTime($event['date_debut']);
$endDate = new DateTime($event['date_fin']);

if ($now < $startDate) {
    $eventStatus = 'upcoming';
    $statusText = 'À venir';
    $statusColor = '#f59e0b';
    $statusIcon = '⏰';
} elseif ($now >= $startDate && $now <= $endDate) {
    $eventStatus = 'ongoing';
    $statusText = 'En cours';
    $statusColor = '#10b981';
    $statusIcon = '🔴';
} else {
    $eventStatus = 'past';
    $statusText = 'Terminé';
    $statusColor = '#6b7280';
    $statusIcon = '✅';
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event['titre']) ?> — ClubsIIT</title>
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
            <a href="../interface/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>
    <div class="page-wrapper">
        <a href="listEvents.php" class="back-link">← Retour aux événements</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 3rem 2.5rem; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
                <div style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.9); border: 1px solid rgba(<?= $eventStatus === 'upcoming' ? '245,158,11' : ($eventStatus === 'ongoing' ? '16,185,129' : '107,114,128') ?>,0.2); border-radius: 20px; padding: 0.5rem 1rem; margin-bottom: 1rem; font-size: 0.9rem; font-weight: 600; color: <?= $eventStatus === 'upcoming' ? '#f59e0b' : ($eventStatus === 'ongoing' ? '#10b981' : '#6b7280') ?>;">
                    <span style="margin-right: 0.5rem;"><?= $statusIcon ?></span>
                    <?= $statusText ?>
                </div>
                <h1 style="font-size: 2.2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Détails de l'événement
                </h1>
                <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Découvrez les informations et participez à cet événement</p>
            </div>
        </div>

        <?php if ($success === 'inscrit'): ?><div class="alert alert-success">Inscription réussie !</div><?php endif; ?>
        <?php if ($success === 'inscription_annulee'): ?><div class="alert alert-warning">Inscription annulée.</div><?php endif; ?>
        <?php if ($success === 'event_modifie'): ?><div class="alert alert-success">Événement modifié.</div><?php endif; ?>
        <?php if ($error === 'deja_inscrit'): ?><div class="alert alert-danger">Vous êtes déjà inscrit.</div><?php endif; ?>
        <?php if ($error === 'event_termine'): ?><div class="alert alert-danger">Cet événement est terminé</div><?php endif; ?>
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem">
                <div>
                    <span style="font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#667eea">
                        <?= htmlspecialchars($event['club_nom']) ?>
                    </span>
                    <div class="card-title" style="font-size:1.3rem; margin-top:.3rem"><?= htmlspecialchars($event['titre']) ?></div>
                </div>
                <?php if ($isResponsable): ?>
                    <div class="action-row" style="margin-top:0">
                        <a href="editEvent.php?id=<?= $event_id ?>" class="btn btn-secondary btn-sm">Modifier</a>
                        <form action="../controllers/eventController.php" method="POST">
                            <input type="hidden" name="event_id" value="<?= $event_id ?>">
                            <button type="submit" name="deleteEvent" class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer cet événement ?')">Supprimer</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            <hr class="divider">

            <!-- Event Details Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📅</div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.5rem;">Date & Heure</div>
                    <div style="color: #64748b; font-size: 0.9rem; line-height: 1.4;">
                        Du <strong><?= date('d/m/Y H:i', strtotime($event['date_debut'])) ?></strong><br>
                        Au <strong><?= date('d/m/Y H:i', strtotime($event['date_fin'])) ?></strong>
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📍</div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.5rem;">Lieu</div>
                    <div style="color: #64748b; font-size: 0.9rem;">
                        <?= htmlspecialchars($event['lieu'] ?? 'Non précisé') ?>
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">👥</div>
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 0.5rem;">Participants</div>
                    <div style="color: #64748b; font-size: 0.9rem;">
                        <?= count($participants) ?> inscrit(s)
                    </div>
                </div>
            </div>

            <?php if (!empty($event['description'])): ?>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="font-weight: 600; color: #1e293b; margin-bottom: 1rem;">Description</div>
                    <div style="color: #64748b; line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($event['description'])) ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="action-row">
                <?php if ($isRegistered): ?>
                    <span class="badge badge-accepted" style="background: #10b981; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600;">✓ Vous êtes inscrit</span>
                    <form action="../controllers/eventController.php" method="POST">
                        <input type="hidden" name="event_id" value="<?= $event_id ?>">
                        <button type="submit" name="leaveEvent" class="btn btn-danger btn-sm"
                            onclick="return confirm('Annuler votre inscription ?')">Annuler l'inscription</button>
                    </form>
                <?php elseif (!$isResponsable): ?>
                    <form action="../controllers/eventController.php" method="POST">
                        <input type="hidden" name="event_id" value="<?= $event_id ?>">
                        <button type="submit" name="joinEvent" class="btn btn-primary btn-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600;">S'inscrire à l'événement</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem;">
            <p class="section-title" style="margin: 0;">Participants (<?= count($participants) ?>)</p>
            <?php if (count($participants) > 0): ?>
                <div style="font-size: 0.9rem; color: #64748b;">
                    👥 Communauté active
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <?php if (empty($participants)): ?>
                <div style="text-align: center; padding: 3rem 2rem; color: #64748b;">
                    <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;">👥</div>
                    <div style="font-weight: 600; margin-bottom: 0.5rem;">Aucun participant pour l'instant</div>
                    <div style="font-size: 0.9rem;">Soyez le premier à vous inscrire à cet événement !</div>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                    <?php foreach ($participants as $p): ?>
                        <div style="display: flex; align-items: center; padding: 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; transition: all 0.2s ease;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; margin-right: 1rem;">
                                <?= strtoupper(substr($p['prenom'], 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #1e293b; font-size: 0.9rem;">
                                    <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?>
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b;">Participant</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>