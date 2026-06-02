<?php
require_once __DIR__ . '/../includes/init.php';
requireLogin();

$user_id = $_SESSION['user_id'];

if (isset($_POST['joinClub'])) {
    $club_id = (int) ($_POST['club_id'] ?? 0);
    if ($club_id <= 0) {
        redirect('../clubs/listClubs.php?error=club_invalide');
    }

    $check = $cnx->prepare('SELECT id FROM club_members WHERE club_id = :club_id AND user_id = :user_id');
    $check->execute([':club_id' => $club_id, ':user_id' => $user_id]);
    if ($check->fetch()) {
        redirect('../clubs/listClubs.php?error=deja_membre');
    }

    $stmt = $cnx->prepare('INSERT INTO club_members (club_id, user_id, status) VALUES (:club_id, :user_id, "en_attente")');
    $stmt->execute([':club_id' => $club_id, ':user_id' => $user_id]);
    redirect('../clubs/listClubs.php?success=demande_envoyee');
}

if (isset($_POST['leaveClub'])) {
    $club_id = (int) ($_POST['club_id'] ?? 0);
    if ($club_id <= 0) {
        redirect('../clubs/listClubs.php?error=club_invalide');
    }

    $stmt = $cnx->prepare('DELETE FROM club_members WHERE club_id = :club_id AND user_id = :user_id');
    $stmt->execute([':club_id' => $club_id, ':user_id' => $user_id]);
    redirect('../clubs/listClubs.php?success=club_quitte');
}

if (isset($_POST['addClub'])) {
    if (!isAdmin()) {
        redirect('../clubs/listClubs.php?error=non_autorise');
    }

    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($nom === '') {
        redirect('../clubs/addClub.php?error=nom_vide');
    }

    $stmt = $cnx->prepare('INSERT INTO clubs (nom, description, responsable_id) VALUES (:nom, :description, :responsable_id)');
    $stmt->execute([':nom' => $nom, ':description' => $description, ':responsable_id' => $user_id]);

    $club_id = $cnx->lastInsertId();
    $stmt2 = $cnx->prepare('INSERT INTO club_members (club_id, user_id, status) VALUES (:club_id, :user_id, "accepte")');
    $stmt2->execute([':club_id' => $club_id, ':user_id' => $user_id]);

    redirect('../clubs/listClubs.php?success=club_cree');
}

if (isset($_POST['editClub'])) {
    $club_id     = (int) ($_POST['club_id'] ?? 0);
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $check = $cnx->prepare('SELECT id FROM clubs WHERE id = :id AND responsable_id = :user_id');
    $check->execute([':id' => $club_id, ':user_id' => $user_id]);
    if (!$check->fetch()) {
        redirect('../clubs/listClubs.php?error=non_autorise');
    }

    if ($nom === '') {
        redirect("../clubs/editClub.php?id=$club_id&error=nom_vide");
    }

    $stmt = $cnx->prepare('UPDATE clubs SET nom = :nom, description = :description WHERE id = :id');
    $stmt->execute([':nom' => $nom, ':description' => $description, ':id' => $club_id]);
    redirect("../clubs/detailClub.php?id=$club_id&success=club_modifie");
}

if (isset($_POST['deleteClub'])) {
    $club_id = (int) ($_POST['club_id'] ?? 0);

    $check = $cnx->prepare('SELECT id FROM clubs WHERE id = :id AND responsable_id = :user_id');
    $check->execute([':id' => $club_id, ':user_id' => $user_id]);
    if (!$check->fetch()) {
        redirect('../clubs/listClubs.php?error=non_autorise');
    }

    $stmt = $cnx->prepare('DELETE FROM clubs WHERE id = :id');
    $stmt->execute([':id' => $club_id]);
    redirect('../clubs/listClubs.php?success=club_supprime');
}

if (isset($_POST['approveMember'])) {
    $member_id = (int) ($_POST['member_id'] ?? 0);
    $club_id   = (int) ($_POST['club_id'] ?? 0);

    $check = $cnx->prepare('SELECT id FROM clubs WHERE id = :id AND responsable_id = :user_id');
    $check->execute([':id' => $club_id, ':user_id' => $user_id]);
    if (!$check->fetch()) {
        redirect('../clubs/listClubs.php?error=non_autorise');
    }

    $stmt = $cnx->prepare('UPDATE club_members SET status = "accepte" WHERE id = :id AND club_id = :club_id');
    $stmt->execute([':id' => $member_id, ':club_id' => $club_id]);
    redirect("../members/approveMembers.php?club_id=$club_id&success=membre_accepte");
}

if (isset($_POST['refuseMember'])) {
    $member_id = (int) ($_POST['member_id'] ?? 0);
    $club_id   = (int) ($_POST['club_id'] ?? 0);

    $check = $cnx->prepare('SELECT id FROM clubs WHERE id = :id AND responsable_id = :user_id');
    $check->execute([':id' => $club_id, ':user_id' => $user_id]);
    if (!$check->fetch()) {
        redirect('../clubs/listClubs.php?error=non_autorise');
    }

    $stmt = $cnx->prepare('UPDATE club_members SET status = "refuse" WHERE id = :id AND club_id = :club_id');
    $stmt->execute([':id' => $member_id, ':club_id' => $club_id]);
    redirect("../members/approveMembers.php?club_id=$club_id&success=membre_refuse");
}

