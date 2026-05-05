<?php
session_start();
require_once "../CONFIG/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../index.php");
    exit();
}

$success = $error = "";

// MODE MODIFICATION
$editMode = false;
$id = "";
$nom = "";

// SI CLICK SUR MODIFIER
if(isset($_GET['edit'])){
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM membres WHERE id=?");
    $stmt->execute([$id]);
    $membre = $stmt->fetch();

    if($membre){
        $editMode = true;
        $nom = $membre['nom'];
    }
}

// AJOUT
if(isset($_POST['add'])){
    $nom = trim($_POST['nom']);

    if($nom){
        $stmt = $pdo->prepare("INSERT INTO membres (nom) VALUES (?)");
        if($stmt->execute([$nom])){
            $success = "Membre ajouté ✅";
        }
    }
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nom = trim($_POST['nom']);

    if($nom){
        $stmt = $pdo->prepare("UPDATE membres SET nom=? WHERE id=?");
        if($stmt->execute([$nom, $id])){
            $success = "Membre modifié ✅";
            $editMode = false;
            $nom = "";
        }
    }
}

// DELETE
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM membres WHERE id=?");
    $stmt->execute([$id]);
    header("Location: membre.php");
    exit();
}

// PAGINATION
$limit = 5; // nombre d'éléments par page

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// Total des membres
$totalQuery = $pdo->query("SELECT COUNT(*) as total FROM membres");
$total = $totalQuery->fetch()['total'];

$totalPages = ceil($total / $limit);

// Récupération des membres avec LIMIT
$stmt = $pdo->prepare("SELECT * FROM membres ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$membres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Membres</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex flex-col md:flex-row min-h-screen">

    <?php include '../sidebar.php'; ?> 

    <div class="flex-1 p-4 md:p-8">

        <h2 class="text-2xl sm:text-3xl font-bold mb-6 text-gray-700 text-center">Gestion des membres</h2>

        <!-- FORMULAIRE AJOUT / MODIF -->
        <div class="bg-white p-6 rounded-xl shadow-md mb-8">
            <h3 class="text-xl font-semibold mb-4">
                <?= $editMode ? "Modifier un membre" : "Ajouter un membre" ?>
            </h3>

            <?php if($success): ?>
                <p class="text-green-500 mb-4"><?= $success ?></p>
            <?php endif; ?>

            <form method="POST" class="flex gap-4">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="text" name="nom" placeholder="Nom complet" value="<?= htmlspecialchars($nom) ?>" required
                       class="flex-1 p-3 border rounded-xl">

                <?php if($editMode): ?>
                    <button type="submit" name="update" class="bg-yellow-500 text-white px-4 rounded-xl">
                        Modifier
                    </button>
                    <a href="membre.php" class="bg-gray-400 text-white px-4 rounded-xl flex items-center">
                        Annuler
                    </a>
                <?php else: ?>
                    <button type="submit" name="add" class="bg-blue-600 text-white px-4 rounded-xl">
                        Ajouter
                    </button>
                <?php endif; ?>
            </form>
        </div>

        <!-- TABLEAU -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md overflow-x-auto">
            <h3 class="text-lg sm:text-xl font-semibold mb-4">Liste des membres</h3>

            <table class="min-w-full border text-center">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 sm:p-3 border">Nom</th>
                        <th class="p-2 sm:p-3 border">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($membres as $membre): ?>
                        <tr>
                            <td class="p-2 sm:p-3 border"><?= htmlspecialchars($membre['nom']) ?></td>
                            <td class="p-2 sm:p-3 border flex justify-center gap-2">

                                <!-- Modifier -->
                                <a href="?edit=<?= $membre['id'] ?>"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600">
                                   Modifier
                                </a>

                                <!-- Supprimer -->
                                <a href="?delete=<?= $membre['id'] ?>"
                                   class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-700"
                                   onclick="return confirm('Voulez-vous vraiment supprimer ce membre ?')">
                                   Supprimer
                                </a>

                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if(count($membres) == 0): ?>
                        <tr>
                            <td colspan="2" class="p-3 border text-center text-gray-500">Aucun membre</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
                             <!-- PAGINATION -->
<div class="flex justify-center mt-6 gap-2 flex-wrap">

    <!-- Bouton précédent -->
    <?php if($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>"
           class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400">
           Précédent
        </a>
    <?php endif; ?>

    <!-- Numéros de pages -->
    <?php for($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>"
           class="px-3 py-1 rounded-lg <?= ($i == $page) ? 'bg-blue-600 text-white' : 'bg-gray-200' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <!-- Bouton suivant -->
    <?php if($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>"
           class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400">
           Suivant
        </a>
    <?php endif; ?>

</div>

        </div>

    </div>
</div>

</body>
</html>