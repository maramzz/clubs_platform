<?php
session_start();
require_once("../config/connexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$club_id = (int) ($_GET['club_id'] ?? 0);

// vérifier que c'est bien le responsable de ce club
$check = $cnx->prepare("SELECT id FROM clubs WHERE id = :id AND responsable_id = :user_id");
$check->execute([':id' => $club_id, ':user_id' => $_SESSION['user_id']]);
if (!$check->fetch()) {
    header("Location: ../clubs/listClubs.php?error=non_autorise");
    exit();
}

// demandes en attente
$pendingStmt = $cnx->prepare(
    "SELECT cm.id, cm.status, u.nom, u.prenom, u.email, cm.date_adhesion
     FROM club_members cm
     JOIN users u ON cm.user_id = u.id
     WHERE cm.club_id = :club_id AND cm.status = 'en_attente'
     ORDER BY cm.date_adhesion ASC"
);
$pendingStmt->execute([':club_id' => $club_id]);
$pending = $pendingStmt->fetchAll(PDO::FETCH_ASSOC);

// membres acceptés
$membersStmt = $cnx->prepare(
    "SELECT cm.id, u.nom, u.prenom, u.email, cm.date_adhesion
     FROM club_members cm
     JOIN users u ON cm.user_id = u.id
     WHERE cm.club_id = :club_id AND cm.status = 'accepte'
     ORDER BY cm.date_adhesion ASC"
);
$membersStmt->execute([':club_id' => $club_id]);
$members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);

$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des membres</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="navbar">
        <a class="navbar-brand" href="../interface/index.php">Clubs<span>IIT</span></a>
        <div class="navbar-links">
            <a href="../clubs/listClubs.php">Clubs</a>
            <a href="../interface/logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="page-wrapper">

        <a href="../clubs/detailClub.php?id=<?= $club_id ?>" class="back-link">← Retour au club</a>
        <h2 class="page-title">Gestion des membres</h2>

        <?php if ($success === 'membre_accepte'): ?><div class="alert alert-success">Membre accepté.</div><?php endif; ?>
        <?php if ($success === 'membre_refuse'): ?><div class="alert alert-warning">Demande refusée.</div><?php endif; ?>

        <!-- Demandes en attente -->
        <p class="section-title">Demandes en attente (<?= count($pending) ?>)</p>
        <div class="card">
            <?php if (empty($pending)): ?>
                <p class="card-text">Aucune demande en attente.</p>
            <?php else: ?>
                <?php foreach ($pending as $p): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:.8rem 0; border-bottom:1px solid #e2e8f0; flex-wrap:wrap; gap:.5rem">
                        <div>
                            <strong><?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?></strong>
                            <span class="card-meta" style="margin-left:.5rem"><?= htmlspecialchars($p['email']) ?></span>
                            <br><span class="card-meta">Demande le <?= date('d/m/Y', strtotime($p['date_adhesion'])) ?></span>
                        </div>
                        <div class="action-row" style="margin-top:0">
                            <form action="../controllers/clubController.php" method="POST">
                                <input type="hidden" name="member_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="club_id" value="<?= $club_id ?>">
                                <button type="submit" name="approveMember" class="btn btn-success btn-sm">✓ Accepter</button>
                            </form>
                            <form action="../controllers/clubController.php" method="POST">
                                <input type="hidden" name="member_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="club_id" value="<?= $club_id ?>">
                                <button type="submit" name="refuseMember" class="btn btn-danger btn-sm">✗ Refuser</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Membres acceptés -->
        <p class="section-title">Membres acceptés (<?= count($members) ?>)</p>
        <div class="card">
            <?php if (empty($members)): ?>
                <p class="card-text">Aucun membre pour l'instant.</p>
            <?php else: ?>
                <table class="table">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Membre depuis</th>
                    </tr>
                    <?php foreach ($members as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nom']) ?></td>
                            <td><?= htmlspecialchars($m['prenom']) ?></td>
                            <td><?= htmlspecialchars($m['email']) ?></td>
                            <td><?= date('d/m/Y', strtotime($m['date_adhesion'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

    </div>
</body>

</html>