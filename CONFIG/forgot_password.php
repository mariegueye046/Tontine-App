<?php
session_start();
require_once "db.php";

if (isset($_POST['send_link'])) {
    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $token = bin2hex(random_bytes(50));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);


        $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)")
            ->execute([$email, $token, $expires]);

        $resetLink = "http://localhost/reset_password.php?token=$token";

        $success = "Lien de réinitialisation envoyé à votre email !<br>Lien de test : <a href='$resetLink'>$resetLink</a>";
    } else {
        $error = "Email non trouvé ❌";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-2xl w-full max-w-sm">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">🔑 Mot de passe oublié</h2>

        <?php if (isset($error)): ?>
            <p class="text-red-500 text-sm mb-4 text-center"><?= $error ?></p>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <p class="text-green-500 text-sm mb-4 text-center"><?= $success ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="email" name="email" placeholder="Votre email" required
                class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">

            <button type="submit" name="send_link"
                class="w-full bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition duration-300">
                Envoyer le lien
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            <a href="index.php" class="text-blue-600 hover:underline">Retour à la connexion</a>
        </p>
    </div>
</body>

</html>