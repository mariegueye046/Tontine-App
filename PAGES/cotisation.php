<?php
session_start();
require_once "../CONFIG/db.php";

// Protection
if(!isset($_SESSION['admin'])){
    header("Location: ../CONFIG/index.php");
    exit();
}

$success = $error = "";

/* =========================
   AJOUT MEMBRE
========================= */
if(isset($_POST['add_membre'])){
    $nom = trim($_POST['nom_membre']);
    $tel = trim($_POST['tel_membre']);

    if($nom && $tel){
        $stmt = $pdo->prepare("INSERT INTO membres (nom, telephone) VALUES (?, ?)");
        $stmt->execute([$nom, $tel]);
        $success = "Membre ajouté ✅";
    } else {
        $error = "Champs obligatoires ❌";
    }
}

/* =========================
   AJOUT COTISATION
========================= */
if(isset($_POST['add_cotisation'])){
    $stmt = $pdo->prepare("INSERT INTO cotisations (membre_id, mois, montant, date_paiement, statut) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['membre_id'],
        $_POST['mois'],
        $_POST['montant'],
        date('Y-m-d'),
        $_POST['statut']
    ]);

    header("Location: cotisation.php");
    exit();
}

/* =========================
   MEMBRES (SELECT)
========================= */
$membres = $pdo->query("SELECT * FROM membres ORDER BY nom ASC")->fetchAll();

/* =========================
   PAGINATION + RECHERCHE
========================= */
$limit = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? "";

/* TOTAL */
$sqlCount = "SELECT COUNT(*) FROM cotisations c
             JOIN membres m ON c.membre_id = m.id";

$params = [];

if($search){
    $sqlCount .= " WHERE m.nom LIKE :search";
    $params['search'] = "%$search%";
}

$stmt = $pdo->prepare($sqlCount);
$stmt->execute($params);
$total = $stmt->fetchColumn();

$totalPages = ceil($total / $limit);

/* DATA */
$sql = "SELECT c.*, m.nom FROM cotisations c
        JOIN membres m ON c.membre_id = m.id";

if($search){
    $sql .= " WHERE m.nom LIKE :search";
}

$sql .= " ORDER BY c.id DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

if($search){
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$cotisations = $stmt->fetchAll();

/* =========================
   TOTAL PAR MOIS
========================= */
$totaux = $pdo->query("SELECT mois, SUM(montant) as total FROM cotisations GROUP BY mois")->fetchAll();

/* =========================
   EXPORT CSV
========================= */
if(isset($_GET['export']) && $_GET['export'] === 'csv'){

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=cotisations.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Membre','Mois','Montant','Statut','Date']);

    $sqlExport = "SELECT c.*, m.nom FROM cotisations c
                  JOIN membres m ON c.membre_id = m.id";

    if($search){
        $sqlExport .= " WHERE m.nom LIKE :search";
    }

    $stmt = $pdo->prepare($sqlExport);

    if($search){
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt->execute();
    }

    while($row = $stmt->fetch()){
        fputcsv($output, [
            $row['nom'],
            $row['mois'],
            $row['montant'],
            $row['statut'],
            $row['date_paiement']
        ]);
    }

    fclose($output);
    exit();
}

$mois_list = ["Janvier","Février","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","Décembre"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion Cotisations</title>

<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex flex-col md:flex-row min-h-screen">

    <?php include '../sidebar.php'; ?> <!-- Sidebar -->

    <div class="flex-1 p-4 md:p-8">

<h2 class="text-2xl sm:text-3xl font-bold mb-6 text-gray-700 text-center">Cotisations</h2>

<!-- Ajouter une cotisation -->
<div class="bg-white p-4 sm:p-6 rounded-xl shadow-md mb-6">
    <h3 class="text-lg sm:text-xl font-semibold mb-4">Ajouter une cotisation</h3>
    <form method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <select name="membre_id" required class="p-2 sm:p-3 border rounded-xl w-full">
            <option value="">Sélectionner un membre</option>
            <?php foreach($membres as $m): ?>
                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="mois" required class="p-2 sm:p-3 border rounded-xl w-full">
            <option value="">Sélectionner un mois</option>
            <?php foreach($mois_list as $m): ?>
                <option value="<?= $m ?>"><?= $m ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="montant" placeholder="Montant" required step="0.01" class="p-2 sm:p-3 border rounded-xl w-full">
        <select name="statut" required class="p-2 sm:p-3 border rounded-xl w-full">
            <option value="paye">Payé</option>
            <option value="non_paye">Non payé</option>
        </select>
        <button type="submit" name="add_cotisation" class="bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition sm:col-span-2 lg:col-span-4">
            Enregistrer
        </button>
    </form>
</div>


<div class="mb-4">
    <form method="GET" class="flex flex-col sm:flex-row gap-2 items-center">
        <input type="text" name="search" placeholder="Rechercher un membre..."
               value="<?= htmlspecialchars($search) ?>"
               class="p-2 sm:p-3 border rounded-xl flex-1 w-full">
        <div class="flex gap-2 mt-2 sm:mt-0">
            <button type="submit" class="bg-blue-600 text-white p-2 sm:p-3 rounded-xl hover:bg-blue-700 transition">Rechercher</button>
            <?php if($search): ?>
                <a href="cotisation.php" class="text-red-500 hover:underline p-2 sm:p-3 rounded-xl border">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Liste cotisations -->
<div class="bg-white p-4 sm:p-6 rounded-xl shadow-md mb-6 overflow-x-auto">
    <h3 class="text-lg sm:text-xl font-semibold mb-4">Liste des cotisations</h3>
    <table class="min-w-full border text-sm sm:text-base">
        <thead class="bg-gray-200">
            <tr class="text-center">
                
                <th class="p-2 border">Membre</th>
                <th class="p-2 border">Mois</th>
                <th class="p-2 border">Montant</th>
                <th class="p-2 border">Statut</th>
                <th class="p-2 border">Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($cotisations as $c): ?>
                <tr class="text-center">
                   
                    <td class="p-2 border"><?= htmlspecialchars($c['nom']) ?></td>
                    <td class="p-2 border"><?= htmlspecialchars($c['mois']) ?></td>
                    <td class="p-2 border"><?= number_format($c['montant'], 2) ?> FCFA</td>
                    <td class="p-2 border <?= $c['statut']=='paye'?'text-green-500':'text-red-500' ?>"><?= ucfirst($c['statut']) ?></td>
                    <td class="p-2 border"><?= $c['date_paiement'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if(count($cotisations) == 0): ?>
                <tr>
                    <td colspan="6" class="p-3 border text-center text-gray-500">Aucune cotisation</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
 <div class="flex justify-center mt-6 gap-2 flex-wrap">

<?php if($page > 1): ?>
<a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>" class="px-3 py-1 bg-gray-300 rounded">Précédent</a>
<?php endif; ?>

<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
class="px-3 py-1 <?= $i==$page ? 'bg-blue-600 text-white' : 'bg-gray-200' ?> rounded">
<?= $i ?>
</a>
<?php endfor; ?>

<?php if($page < $totalPages): ?>
<a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>" class="px-3 py-1 bg-gray-300 rounded">Suivant</a>
<?php endif; ?>

</div>

    <div class="flex justify-end mt-4">
        <button id="downloadPDF" class="bg-blue-600 text-white p-2 sm:p-3 rounded-xl hover:bg-blue-700 transition ml-2">
    🖨️ Télécharger PDF
</button>
    </div>
</div>

<!-- Total par mois -->
<div class="bg-white p-4 sm:p-6 rounded-xl shadow-md overflow-x-auto">
    <h3 class="text-lg sm:text-xl font-semibold mb-4">Total par mois</h3>
    <ul class="list-disc list-inside">
        <?php foreach($totaux as $t): ?>
            <li><?= htmlspecialchars($t['mois']) ?> : <?= number_format($t['total'], 2) ?> FCFA</li>
        <?php endforeach; ?>
        <?php if(count($totaux)==0): ?>
            <li class="text-gray-500">Aucun paiement enregistré</li>
        <?php endif; ?>
    </ul>
</div>

</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script>
document.getElementById('downloadPDF').addEventListener('click', function () {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Récupérer les données du tableau HTML
    const rows = [];
    const table = document.querySelector('table tbody');
    table.querySelectorAll('tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            row.push(td.innerText);
        });
        if(row.length) rows.push(row);
    });

   
    const headers = [];
    document.querySelectorAll('table thead th').forEach(th => headers.push(th.innerText));

    doc.autoTable({
        head: [headers],
        body: rows,
        startY: 20,
    });

    doc.save('cotisations.pdf');
});
</script>
</body>
</html>