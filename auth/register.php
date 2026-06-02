<?php
require_once __DIR__ . '/../includes/init.php';
if (isLoggedIn()) {
    redirect('../interface/index.php');
}
$error = $_GET['error'] ?? '';
$basePath = '..';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — ClubsIIT</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/nav.php'; ?>


    <div class="centered-page">
        <div class="form-card" style="max-width:460px">

            <h2 class="page-title">Créer un compte</h2>

            <?php if ($error === 'champs_vides'): ?>
                <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
            <?php elseif ($error === 'email_existe'): ?>
                <div class="alert alert-danger">Cet email est déjà utilisé.</div>
            <?php elseif ($error === 'email_invalide'): ?>
                <div class="alert alert-danger">Email invalide.</div>
            <?php elseif ($error === 'password_court'): ?>
                <div class="alert alert-danger">Le mot de passe doit contenir au moins 6 caractères.</div>
            <?php endif; ?>

            <form action="../controllers/authController.php" method="POST">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem">
                    <div class="field">
                        <label>Nom</label>
                        <input type="text" name="nom" required>
                    </div>
                    <div class="field">
                        <label>Prénom</label>
                        <input type="text" name="prenom" required>
                    </div>
                </div>
                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="field">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="Minimum 6 caractères" required>
                </div>
                <button type="submit" name="register" class="btn btn-primary btn-block">
                    S'inscrire
                </button>
            </form>

            <p style="text-align:center; margin-top:1.2rem; font-size:.9rem; color:#718096">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </p>
        </div>
    </div>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>