<?php
session_start();
require_once "db.php";

if(!isset($_GET['token'])){
    die("Token invalide.");
}

$token = $_GET['token'];

$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ?");
$stmt->execute([$token]);
$reset = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$reset || $reset['expires_at'] < date('Y-m-d H:i:s')){
    die("Lien expiré ou invalide.");
}

if(isset($_POST['reset_password'])){
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm){
        $error = "Les mots de passe ne correspondent pas ❌";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE admin SET password = ? WHERE email = ?")
            ->execute([$hashed, $reset['email']]);

        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$reset['email']]);

        $success = "Mot de passe réinitialisé ✅ <a href='login.php'>Connexion</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Réinitialiser le mot de passe</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-6 sm:p-8 rounded-2xl shadow-2xl w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">🔄 Réinitialiser le mot de passe</h2>

    <?php if(isset($error)): ?>
        <p class="text-red-500 text-sm mb-4 text-center"><?= $error ?></p>
    <?php endif; ?>
    <?php if(isset($success)): ?>
        <p class="text-green-500 text-sm mb-4 text-center"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <input type="password" name="password" placeholder="Nouveau mot de passe" required
               class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">
        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required
               class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

        <button type="submit" name="reset_password"
                class="w-full bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition duration-300">
            Réinitialiser
        </button>
    </form>
</div>
</body>
</html>