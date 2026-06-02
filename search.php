<?php
require_once __DIR__ . '/includes/init.php';
requireLogin();

$query  = trim($_GET['q']    ?? '');
$type   = $_GET['type']      ?? 'all';
$clubs  = [];
$events = [];
$basePath = '.';

if ($query !== '') {

    // recherche dans les clubs
    if ($type === 'all' || $type === 'clubs') {
        $stmt = $cnx->prepare(
            "SELECT c.*, u.nom AS resp_nom, u.prenom AS resp_prenom
             FROM clubs c
             JOIN users u ON c.responsable_id = u.id
             WHERE c.nom LIKE :q OR c.description LIKE :q
             ORDER BY c.nom ASC"
        );
        $stmt->execute([':q' => '%' . $query . '%']);
        $clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // recherche dans les événements
    if ($type === 'all' || $type === 'events') {
        $stmt = $cnx->prepare(
            "SELECT e.*, c.nom AS club_nom
             FROM events e
             JOIN clubs c ON e.club_id = c.id
             WHERE e.titre LIKE :q OR e.description LIKE :q OR e.lieu LIKE :q
             ORDER BY e.date_debut ASC"
        );
        $stmt->execute([':q' => '%' . $query . '%']);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$totalResults = count($clubs) + count($events);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/includes/nav.php'; ?>
    <div class="page-wrapper">
        <a href="interface/index.php" class="back-link">← Accueil</a>

        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 2px solid #e2e8f0; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20%; right: -10%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(59,130,246,0.08), transparent); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -15%; left: -5%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(139,92,246,0.06), transparent); border-radius: 50%;"></div>
            <div style="position: relative; z-index: 1;">
                
                <h1 style="font-size: 2rem; font-weight: 800; background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; letter-spacing: -0.5px;">
                    Recherche
                </h1>
                <p style="color: #64748b; font-size: 1rem; margin-bottom: 1.5rem;">Trouvez facilement les clubs et événements qui vous intéressent</p>

                <form action="search.php" method="GET" style="background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); border-radius: 16px; padding: 1.5rem; border: 1px solid rgba(226,232,240,0.5); display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                    <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="🔎 Rechercher un club, événement, lieu..." style="flex: 1; min-width: 200px; padding: 0.8rem 1rem; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 1rem; background: rgba(255,255,255,0.9);">
                    <select name="type" style="padding: 0.8rem 1rem; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 1rem; background: rgba(255,255,255,0.9);">
                        <option value="all" <?= $type === 'all'    ? 'selected' : '' ?>>Tout</option>
                        <option value="clubs" <?= $type === 'clubs'  ? 'selected' : '' ?>>Clubs</option>
                        <option value="events" <?= $type === 'events' ? 'selected' : '' ?>>Événements</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Rechercher
                    </button>
                </form>
            </div>
        </div>

        <?php if ($query !== ''): ?>
            <p style="color:#718096; font-size:.9rem; margin-bottom:1.2rem">
                <?= $totalResults ?> résultat(s) pour <strong>"<?= htmlspecialchars($query) ?>"</strong>
            </p>

            <?php if ($type === 'all' || $type === 'clubs'): ?>
                <p class="section-title">Clubs (<?= count($clubs) ?>)</p>
                <?php if (empty($clubs)): ?>
                    <div class="card">
                        <p class="card-text">Aucun club trouvé.</p>
                    </div>
                <?php else: ?>
                    <div class="cards-grid">
                        <?php foreach ($clubs as $club): ?>
                            <div class="card">
                                <div class="card-title"><?= htmlspecialchars($club['nom']) ?></div>
                                <p class="card-meta">Responsable : <?= htmlspecialchars($club['resp_prenom'] . ' ' . $club['resp_nom']) ?></p>
                                <p class="card-text"><?= htmlspecialchars(mb_strimwidth($club['description'] ?? '', 0, 100, '...')) ?></p>
                                <a href="clubs/detailClub.php?id=<?= $club['id'] ?>" class="btn btn-secondary btn-sm">Voir le club</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($type === 'all' || $type === 'events'): ?>
                <p class="section-title">Événements (<?= count($events) ?>)</p>
                <?php if (empty($events)): ?>
                    <div class="card">
                        <p class="card-text">Aucun événement trouvé.</p>
                    </div>
                <?php else: ?>
                    <div class="cards-grid">
                        <?php foreach ($events as $ev): ?>
                            <div class="card">
                                <span style="font-size:.75rem; font-weight:600; text-transform:uppercase; color:#667eea"><?= htmlspecialchars($ev['club_nom']) ?></span>
                                <div class="card-title" style="margin-top:.3rem"><?= htmlspecialchars($ev['titre']) ?></div>
                                <p class="card-meta">📅 <?= date('d/m/Y H:i', strtotime($ev['date_debut'])) ?></p>
                                <p class="card-meta">📍 <?= htmlspecialchars($ev['lieu'] ?? 'Non précisé') ?></p>
                                <a href="events/detailEvent.php?id=<?= $ev['id'] ?>" class="btn btn-secondary btn-sm">Voir l'événement</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        <?php endif; ?>
    </div>

    <?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>

</html>