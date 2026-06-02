<?php
require_once __DIR__ . '/../includes/init.php';
requireLogin();

$user_id = $_SESSION['user_id'];

if (isset($_POST['addEvent'])) {
    if (!isAdmin()) {
        redirect('../events/listEvents.php?error=non_autorise');
    }

    $club_id     = (int) ($_POST['club_id'] ?? 0);
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_debut  = trim($_POST['date_debut'] ?? '');
    $date_fin    = trim($_POST['date_fin'] ?? '');
    $lieu        = trim($_POST['lieu'] ?? '');

    if ($club_id <= 0 || $titre === '' || $date_debut === '' || $date_fin === '') {
        redirect("../events/addEvent.php?club_id=$club_id&error=champs_vides");
    }

    if ($date_fin < $date_debut) {
        redirect("../events/addEvent.php?club_id=$club_id&error=date_invalide");
    }

    $stmt = $cnx->prepare(
        'INSERT INTO events (club_id, titre, description, date_debut, date_fin, lieu)
         VALUES (:club_id, :titre, :description, :date_debut, :date_fin, :lieu)'
    );
    $stmt->execute([
        ':club_id'     => $club_id,
        ':titre'       => $titre,
        ':description' => $description,
        ':date_debut'  => $date_debut,
        ':date_fin'    => $date_fin,
        ':lieu'        => $lieu,
    ]);

    $event_id = $cnx->lastInsertId();
    $stmt2 = $cnx->prepare('INSERT INTO event_participants (event_id, user_id) VALUES (:event_id, :user_id)');
    $stmt2->execute([':event_id' => $event_id, ':user_id' => $user_id]);

    redirect('../events/listEvents.php?success=event_cree');
}

if (isset($_POST['editEvent'])) {
    $event_id    = (int) ($_POST['event_id'] ?? 0);
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_debut  = trim($_POST['date_debut'] ?? '');
    $date_fin    = trim($_POST['date_fin'] ?? '');
    $lieu        = trim($_POST['lieu'] ?? '');

    $check = $cnx->prepare(
        'SELECT e.id FROM events e
         JOIN clubs c ON e.club_id = c.id
         WHERE e.id = :event_id AND c.responsable_id = :user_id'
    );
    $check->execute([':event_id' => $event_id, ':user_id' => $user_id]);
    if (!$check->fetch()) {
        redirect('../events/listEvents.php?error=non_autorise');
    }

    if ($titre === '' || $date_debut === '' || $date_fin === '') {
        redirect("../events/editEvent.php?id=$event_id&error=champs_vides");
    }

    $stmt = $cnx->prepare(
        'UPDATE events SET titre = :titre, description = :description,
         date_debut = :date_debut, date_fin = :date_fin, lieu = :lieu
         WHERE id = :id'
    );
    $stmt->execute([
        ':titre'       => $titre,
        ':description' => $description,
        ':date_debut'  => $date_debut,
        ':date_fin'    => $date_fin,
        ':lieu'        => $lieu,
        ':id'          => $event_id,
    ]);

    redirect("../events/detailEvent.php?id=$event_id&success=event_modifie");
}

if (isset($_POST['deleteEvent'])) {
    $event_id = (int) ($_POST['event_id'] ?? 0);

    $check = $cnx->prepare(
        'SELECT e.id FROM events e
         JOIN clubs c ON e.club_id = c.id
         WHERE e.id = :event_id AND c.responsable_id = :user_id'
    );
    $check->execute([':event_id' => $event_id, ':user_id' => $user_id]);
    if (!$check->fetch()) {
        redirect('../events/listEvents.php?error=non_autorise');
    }

    $stmt = $cnx->prepare('DELETE FROM events WHERE id = :id');
    $stmt->execute([':id' => $event_id]);
    redirect('../events/listEvents.php?success=event_supprime');
}

if (isset($_POST['joinEvent'])) {
    $event_id = (int) ($_POST['event_id'] ?? 0);

    $checkDate = $cnx->prepare('SELECT date_fin FROM events WHERE id = :id');
    $checkDate->execute([':id' => $event_id]);
    $event = $checkDate->fetch();

    if (!$event || $event['date_fin'] < date('Y-m-d H:i:s')) {
        redirect("../events/detailEvent.php?id=$event_id&error=event_termine");
    }

    $check = $cnx->prepare('SELECT id FROM event_participants WHERE event_id = :event_id AND user_id = :user_id');
    $check->execute([':event_id' => $event_id, ':user_id' => $user_id]);
    if ($check->fetch()) {
        redirect("../events/detailEvent.php?id=$event_id&error=deja_inscrit");
    }

    $stmt = $cnx->prepare('INSERT INTO event_participants (event_id, user_id) VALUES (:event_id, :user_id)');
    $stmt->execute([':event_id' => $event_id, ':user_id' => $user_id]);
    redirect("../events/detailEvent.php?id=$event_id&success=inscrit");
}

if (isset($_POST['leaveEvent'])) {
    $event_id = (int) ($_POST['event_id'] ?? 0);

    $stmt = $cnx->prepare('DELETE FROM event_participants WHERE event_id = :event_id AND user_id = :user_id');
    $stmt->execute([':event_id' => $event_id, ':user_id' => $user_id]);
    redirect("../events/detailEvent.php?id=$event_id&success=inscription_annulee");
}
