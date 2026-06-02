<?php
require_once __DIR__ . '/../includes/init.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$stmt = $cnx->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$clubsStmt = $cnx->prepare(
    "SELECT c.id, c.nom, cm.date_adhesion FROM club_members cm
     JOIN clubs c ON cm.club_id = c.id
     WHERE cm.user_id = :user_id AND cm.status = 'accepte'
     ORDER BY cm.date_adhesion DESC"
);
$clubsStmt->execute([':user_id' => $user_id]);
$mesClubs = $clubsStmt->fetchAll(PDO::FETCH_ASSOC);

$eventsStmt = $cnx->prepare(
    "SELECT e.id, e.titre, e.date_debut, e.lieu, c.nom AS club_nom
     FROM event_participants ep
     JOIN events e ON ep.event_id = e.id
     JOIN clubs c ON e.club_id = c.id
     WHERE ep.user_id = :user_id ORDER BY e.date_debut ASC"
);
$eventsStmt->execute([':user_id' => $user_id]);
$mesEvents = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php $basePath = '..'; require_once __DIR__ . '/../includes/nav.php'; ?>

    <div class="page-wrapper">

        <a href="../interface/index.php" class="back-link">← Accueil</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
               
                <h1 style="font-size: 2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Mon profil
                </h1>
                <p style="color: #64748b; font-size: 1rem; margin: 0;">Gérez vos informations personnelles et consultez vos activités</p>
            </div>
        </div>

        <?php if ($success === 'profil_modifie'): ?>
            <div class="alert alert-success">Profil mis à jour avec succès.</div>
        <?php elseif ($success === 'mdp_modifie'): ?>
            <div class="alert alert-success">Mot de passe modifié avec succès.</div>
        <?php elseif ($error === 'mdp_incorrect'): ?>
            <div class="alert alert-danger">Mot de passe actuel incorrect.</div>
        <?php elseif ($error === 'mdp_different'): ?>
            <div class="alert alert-danger">Les nouveaux mots de passe ne correspondent pas.</div>
        <?php elseif ($error === 'email_existe'): ?>
            <div class="alert alert-danger">Cet email est déjà utilisé par un autre compte.</div>
        <?php elseif ($error === 'champs_vides'): ?>
            <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.2rem">

            <div class="card">
                <div class="card-title">Mes informations</div>
                <hr class="divider">
                <form action="../controllers/authController.php" method="POST">
                    <div class="field">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <button type="submit" name="updateProfile" class="btn btn-primary btn-block">
                        Enregistrer
                    </button>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Changer le mot de passe</div>
                <hr class="divider">
                <form action="../controllers/authController.php" method="POST">
                    <div class="field">
                        <label>Mot de passe actuel</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="field">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="new_password" placeholder="Minimum 6 caractères" required>
                    </div>
                    <div class="field">
                        <label>Confirmer</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="updatePassword" class="btn btn-primary btn-block">
                        Changer
                    </button>
                </form>
            </div>

        </div>

        <p class="section-title">Mes clubs (<?= count($mesClubs) ?>)</p>
        <div class="card">
            <?php if (empty($mesClubs)): ?>
                <p class="card-text">Vous n'êtes membre d'aucun club.
                    <a href="../clubs/listClubs.php">Découvrir les clubs</a>
                </p>
            <?php else: ?>
                <?php foreach ($mesClubs as $c): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 0; border-bottom:1px solid #e2e8f0">
                        <a href="../clubs/detailClub.php?id=<?= $c['id'] ?>" style="font-weight:600; color:#1a202c">
                            <?= htmlspecialchars($c['nom']) ?>
                        </a>
                        <span class="card-meta">
                            depuis le <?= date('d/m/Y', strtotime($c['date_adhesion'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <p class="section-title">Mes inscriptions aux événements (<?= count($mesEvents) ?>)</p>
        <div class="card">
            <?php if (empty($mesEvents)): ?>
                <p class="card-text">Aucune inscription.
                    <a href="../events/listEvents.php">Voir les événements</a>
                </p>
            <?php else: ?>
                <?php foreach ($mesEvents as $ev): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 0; border-bottom:1px solid #e2e8f0">
                        <div>
                            <a href="../events/detailEvent.php?id=<?= $ev['id'] ?>" style="font-weight:600; color:#1a202c">
                                <?= htmlspecialchars($ev['titre']) ?>
                            </a>
                            <span class="card-meta" style="margin-left:.5rem">
                                (<?= htmlspecialchars($ev['club_nom']) ?>)
                            </span>
                        </div>
                        <span class="card-meta">
                            <?= date('d/m/Y', strtotime($ev['date_debut'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>