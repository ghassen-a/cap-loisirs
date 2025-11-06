<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2 class="sidebar-title">Menu</h2>
        <button class="sidebar-close" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="sidebar-separator"></div>
    <nav class="sidebar-nav">
        <a href="/" class="nav-link">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="/adherents" class="nav-link">
            <i class="fas fa-users"></i>
            <span>Adhérents</span>
        </a>
        <a href="/activites" class="nav-link">
            <i class="fas fa-dumbbell"></i>
            <span>Activités</span>
        </a>
        <a href="/seances" class="nav-link">
            <i class="fas fa-calendar"></i>
            <span>Séances</span>
        </a>
    </nav>
</aside>

<nav class="bottom-nav">
    <a href="/" class="nav-item">
        <i class="fas fa-home"></i>
        <span class="nav-label">Accueil</span>
    </a>
    <a href="/adherents" class="nav-item">
        <i class="fas fa-users"></i>
        <span class="nav-label">Adhérents</span>
    </a>
    <a href="/activites" class="nav-item">
        <i class="fas fa-dumbbell"></i>
        <span class="nav-label">Activités</span>
    </a>
    <a href="/seances" class="nav-item">
        <i class="fas fa-calendar"></i>
        <span class="nav-label">Séances</span>
    </a>
</nav>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
</script>
