<?php
session_start();
require_once "CONFIG/db.php";

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

   
    if($admin){
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin'] = $admin['id'];
            header("Location: PAGES/dashboard.php");
            exit();
        } else {
            $error = "Mot de passe incorrect ❌";
        }
    } else {
        $error = "Nom d'utilisateur inexistant ❌";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-6 sm:p-8 rounded-2xl shadow-2xl w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">🔐 Connexion Admin</h2>

    <?php if(isset($error)): ?>
        <p class="text-red-500 text-sm mb-4 text-center"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <input type="text" name="username" placeholder="Nom d'utilisateur" required
               class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="password" name="password" placeholder="Mot de passe" required
               class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

        <button type="submit" name="login"
                class="w-full bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition duration-300">
            Se connecter
        </button>
    </form>

    <p class="mt-4 text-center text-sm">
        <a href="../CONFIG/inscription.php" class="text-blue-600 hover:underline">S'inscrire</a>
    </p>
</div>
</body>
</html>