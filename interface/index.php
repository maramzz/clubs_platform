<?php
require_once __DIR__ . '/../includes/init.php';
requireLogin();

$nbClubs  = $cnx->query("SELECT COUNT(*) FROM clubs")->fetchColumn();
$nbEvents = $cnx->query("SELECT COUNT(*) FROM events")->fetchColumn();
$nbUsers  = $cnx->query("SELECT COUNT(*) FROM users WHERE role = 'etudiant'")->fetchColumn();
$basePath = '..';
?>
<-- interface/index.php -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/nav.php'; ?>
    <div class="page-wrapper">

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 3rem 2.5rem; margin-bottom: 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
                
                <h1 style="font-size: 2.2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Bienvenue, <?= htmlspecialchars($_SESSION['user_prenom'] ?? '') ?>
                </h1>
                <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 2rem; font-weight: 500; max-width: 500px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                    Découvrez et participez aux activités de votre université à travers nos clubs et événements.
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="../clubs/listClubs.php" style="background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); color: #475569; padding: 0.9rem 2rem; border-radius: 12px; text-decoration: none; font-weight: 600; border: 2px solid #cbd5e1; transition: transform 0.2s ease, background 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.background='linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%)';" onmouseout="this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%)';">
                        Voir les clubs
                    </a>
                    <a href="../events/listEvents.php" style="background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); color: #475569; padding: 0.9rem 2rem; border-radius: 12px; text-decoration: none; font-weight: 600; border: 2px solid #cbd5e1; transition: transform 0.2s ease, background 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.background='linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%)';" onmouseout="this.style.transform='translateY(0)'; this.style.background='linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%)';">
                        Voir les événements
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-chip">
                <div class="num"><?= $nbClubs ?></div>
                <div class="lbl">Clubs actifs</div>
            </div>
            <div class="stat-chip">
                <div class="num"><?= $nbEvents ?></div>
                <div class="lbl">Événements</div>
            </div>
            <div class="stat-chip">
                <div class="num"><?= $nbUsers ?></div>
                <div class="lbl">Étudiants inscrits</div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>