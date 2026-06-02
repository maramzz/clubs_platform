<?php
require_once __DIR__ . '/../includes/init.php';
if (isLoggedIn()) {
    redirect('../interface/index.php');
}
$error   = $_GET['error']   ?? '';
$success = $_GET['success'] ?? '';
$basePath = '..';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/nav.php'; ?>

    <div class="centered-page">
        <div class="form-card" style="max-width:420px">

            <h2 class="page-title">Connexion</h2>

            <?php if ($error === 'identifiants_incorrects'): ?>
                <div class="alert alert-danger">Email ou mot de passe incorrect.</div>
            <?php elseif ($error === 'email_invalide'): ?>
                <div class="alert alert-danger">Email invalide.</div>
            <?php elseif ($error === 'champs_vides'): ?>
                <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
            <?php endif; ?>
            <?php if ($success === 'compte_cree'): ?>
                <div class="alert alert-success">Compte créé ! Connectez-vous.</div>
            <?php endif; ?>

            <form action="../controllers/authController.php" method="POST">
                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" required autofocus>
                </div>
                <div class="field">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-block">
                    Se connecter
                </button>
            </form>

            <p style="text-align:center; margin-top:1.2rem; font-size:.9rem; color:#718096">
                Pas de compte ? <a href="register.php">S'inscrire</a>
            </p>
        </div>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>