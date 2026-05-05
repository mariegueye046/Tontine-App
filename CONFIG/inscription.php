<?php
session_start();
require_once "db.php";

$msg = "";
$success = "";

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm){
        $msg = "Les mots de passe ne correspondent pas ❌";
    } else {
     
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        if($stmt->fetch()){
            $msg = "Nom d'utilisateur déjà pris ❌";
        } else {
            
            $hash = password_hash($password, PASSWORD_DEFAULT);

          
            $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);

            $success = "Compte créé ✅ Vous pouvez maintenant vous connecter";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-6 sm:p-8 rounded-2xl shadow-2xl w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">📝 Inscription Admin</h2>

    <?php if($msg): ?>
        <p class="text-red-500 text-sm mb-4 text-center"><?= $msg ?></p>
    <?php endif; ?>
    <?php if($success): ?>
        <p class="text-green-500 text-sm mb-4 text-center"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <input type="text" name="username" placeholder="Nom d'utilisateur" required
               class="w-full p-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="password" name="password" placeholder="Mot de passe" required
               class="w-full p-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="password" name="confirm_password" placeholder="Confirmer mot de passe" required
               class="w-full p-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

        <button type="submit" name="register"
                class="w-full bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition duration-300">
            S'inscrire
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Déjà inscrit ? <a href="index.php" class="text-blue-600 hover:underline">Se connecter</a>
    </p>
</div>
</body>
</html>