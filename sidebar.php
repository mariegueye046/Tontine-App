<!-- BOUTON OUVRIR -->
<button id="toggleSidebar" 
    class="md:hidden fixed top-1 z-30 p-4 text-gray-700 text-3xl">
    ☰
</button>

<!-- OVERLAY -->
<div id="overlay" 
    class="fixed inset-0 bg-black bg-opacity-40 hidden z-10 md:hidden">
</div>

<!-- SIDEBAR -->
<div id="sidebar"
    class="bg-white shadow-md min-h-screen p-6 w-64 fixed top-0 left-0 z-20 
    transform -translate-x-full md:translate-x-0 md:static md:flex md:flex-col 
    transition-transform duration-300 ease-in-out">

    <!-- HEADER + BOUTON X -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-gray-700">Menu</h2>

        <!-- BOUTON FERMER -->
        <button id="closeSidebar" class="md:hidden text-gray-700 text-2xl">
            ✕
        </button>
    </div>

    <!-- MENU -->
    <nav class="space-y-4 mt-4">

        <a href="../PAGES/dashboard.php" 
           class="flex items-center gap-2 text-gray-700 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition">
            <span>🏠</span> Dashboard
        </a>

        <a href="../PAGES/membre.php" 
           class="flex items-center gap-2 text-gray-700 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition">
            <span>👥</span> Membres
        </a>

        <a href="../PAGES/cotisation.php" 
           class="flex items-center gap-2 text-gray-700 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition">
            <span>💰</span> Cotisations
        </a>

        <a href="../index.php" 
           class="flex items-center gap-2 text-red-600 hover:text-red-800 p-2 rounded-lg hover:bg-red-50 transition">
            <span>🚪</span> Déconnexion
        </a>

    </nav>
</div>

<!-- SCRIPT -->
<script>
const toggleButton = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const closeBtn = document.getElementById('closeSidebar');

// OUVRIR
toggleButton.addEventListener('click', () => {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
});

// FERMER AVEC X
closeBtn.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
});

// FERMER EN CLIQUANT À CÔTÉ
overlay.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
});
</script>