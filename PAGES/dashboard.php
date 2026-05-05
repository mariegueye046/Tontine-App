<?php
session_start();
require_once "../CONFIG/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../CONFIG/index.php");
    exit();
}


$total_membres = $pdo->query("SELECT COUNT(*) FROM membres")->fetchColumn();
$total_cotisations = $pdo->query("SELECT COUNT(*) FROM cotisations WHERE statut='paye'")->fetchColumn();
$non_payes = $pdo->query("SELECT COUNT(*) FROM cotisations WHERE statut='non_paye'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex flex-col md:flex-row min-h-screen">

   
    <?php include '../sidebar.php'; ?>

   
    <div class="flex-1 p-4 md:p-8">

        <h2 class=" ml-20 text-2xl sm:text-3xl font-bold mb-6 text-gray-700"> Dashboard</h2>

 <div class="p-4 sm:p-6 bg-blue-50 rounded-xl shadow-md">
            <h3 class="text-lg sm:text-xl font-semibold mb-2">Bienvenue, Moutalibe !</h3>
            <p class="text-sm sm:text-base">Utilisez le menu à gauche pour gérer les membres et les cotisations.</p>
        </div><br><br>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mb-6">
           
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md text-center">
                <h3 class="text-gray-500 font-semibold mb-2">Total Membres</h3>
                <p class="text-2xl sm:text-3xl font-bold"><?= $total_membres ?></p>
            </div>

            
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md text-center">
                <h3 class="text-gray-500 font-semibold mb-2">Cotisations Payées</h3>
                <p class="text-2xl sm:text-3xl font-bold"><?= $total_cotisations ?></p>
            </div>

           
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md text-center">
                <h3 class="text-gray-500 font-semibold mb-2">Non Payés</h3>
                <p class="text-2xl sm:text-3xl font-bold text-red-500"><?= $non_payes ?></p>
            </div>
        </div>

    </div>
</div>
</body>
</html>