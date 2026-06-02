<?php
require_once __DIR__ . '/../includes/init.php';

if (isset($_POST['register'])) {
    $nom      = trim($_POST['nom'] ?? '');
    $prenom   = trim($_POST['prenom'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nom === '' || $prenom === '' || $email === '' || $password === '') {
        redirect('../auth/register.php?error=champs_vides');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect('../auth/register.php?error=email_invalide');
    }

    if (strlen($password) < 6) {
        redirect('../auth/register.php?error=password_court');
    }

    $check = $cnx->prepare('SELECT id FROM users WHERE email = :email');
    $check->execute([':email' => $email]);
    if ($check->fetch()) {
        redirect('../auth/register.php?error=email_existe');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = 'INSERT INTO users (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :password)';
    $stmt = $cnx->prepare($sql);
    $stmt->execute([
        ':nom'      => $nom,
        ':prenom'   => $prenom,
        ':email'    => $email,
        ':password' => $hash,
    ]);

    redirect('../auth/login.php?success=compte_cree');
}

if (isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        redirect('../auth/login.php?error=champs_vides');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect('../auth/login.php?error=email_invalide');
    }

    $stmt = $cnx->prepare('SELECT * FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nom']   = $user['nom'];
        $_SESSION['user_prenom']= $user['prenom'];
        $_SESSION['role']       = $user['role'];
        redirect('../interface/index.php');
    }

    redirect('../auth/login.php?error=identifiants_incorrects');
}

if (isset($_POST['updateProfile'])) {
    requireLogin();

    $user_id = $_SESSION['user_id'];
    $nom     = trim($_POST['nom'] ?? '');
    $prenom  = trim($_POST['prenom'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    if ($nom === '' || $prenom === '' || $email === '') {
        redirect('../auth/profile.php?error=champs_vides');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect('../auth/profile.php?error=email_invalide');
    }

    $check = $cnx->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
    $check->execute([':email' => $email, ':id' => $user_id]);
    if ($check->fetch()) {
        redirect('../auth/profile.php?error=email_existe');
    }

    $stmt = $cnx->prepare('UPDATE users SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id');
    $stmt->execute([
        ':nom'    => $nom,
        ':prenom' => $prenom,
        ':email'  => $email,
        ':id'     => $user_id,
    ]);

    $_SESSION['user_nom']    = $nom;
    $_SESSION['user_prenom'] = $prenom;
    redirect('../auth/profile.php?success=profil_modifie');
}

if (isset($_POST['updatePassword'])) {
    requireLogin();

    $user_id          = $_SESSION['user_id'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($current_password === '' || $new_password === '' || $confirm_password === '') {
        redirect('../auth/profile.php?error=champs_vides');
    }

    if ($new_password !== $confirm_password) {
        redirect('../auth/profile.php?error=mdp_different');
    }

    if (strlen($new_password) < 6) {
        redirect('../auth/profile.php?error=mdp_court');
    }

    $stmt = $cnx->prepare('SELECT mot_de_passe FROM users WHERE id = :id');
    $stmt->execute([':id' => $user_id]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($current_password, $user['mot_de_passe'])) {
        redirect('../auth/profile.php?error=mdp_incorrect');
    }

    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $cnx->prepare('UPDATE users SET mot_de_passe = :mdp WHERE id = :id');
    $stmt->execute([':mdp' => $hash, ':id' => $user_id]);

    redirect('../auth/profile.php?success=mdp_modifie');
}

