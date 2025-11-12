<nav class="sidebar" id="sidebar" aria-label="Navigation principale">
    <div class="sidebar-header">
        <h2 class="sidebar-title">Menu</h2>
        <button class="sidebar-close" onclick="toggleSidebar()" aria-label="Fermer le menu">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="sidebar-separator"></div>
    <ul class="sidebar-nav">
        <li>
            <a href="/" class="nav-link" aria-label="Accueil">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="/adherents" class="nav-link" aria-label="Gestion des adhérents">
                <i class="fas fa-users"></i>
                <span>Adhérents</span>
            </a>
        </li>
        <li>
            <a href="/activites" class="nav-link" aria-label="Gestion des activités">
                <i class="fas fa-dumbbell"></i>
                <span>Activités</span>
            </a>
        </li>
        <li>
            <a href="/seances" class="nav-link" aria-label="Calendrier des séances">
                <i class="fas fa-calendar-alt"></i>
                <span>Séances</span>
            </a>
        </li>
    </ul>
</nav>

<nav class="bottom-nav" aria-label="Navigation mobile">
    <a href="/" class="nav-item" aria-label="Accueil">
        <i class="fas fa-home"></i>
        <span class="nav-label">Accueil</span>
    </a>
    <a href="/adherents" class="nav-item" aria-label="Adhérents">
        <i class="fas fa-users"></i>
        <span class="nav-label">Adhérents</span>
    </a>
    <a href="/activites" class="nav-item" aria-label="Activités">
        <i class="fas fa-dumbbell"></i>
        <span class="nav-label">Activités</span>
    </a>
    <a href="/seances" class="nav-item" aria-label="Séances">
        <i class="fas fa-calendar-alt"></i>
        <span class="nav-label">Séances</span>
    </a>
</nav>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
</script>
