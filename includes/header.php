<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="index.php" class="nav-logo">
            <span class="nav-logo-mark"><i class="fas fa-shoe-prints"></i></span>
            <span>Cashoes</span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="nav-links" id="navLinks">
            <li>
                <a href="index.php" class="nav-link <?= ($current_page ?? '') === 'home' ? 'active' : '' ?>">
                    Beranda
                </a>
            </li>
            <li>
                <a href="index.php#layanan" class="nav-link">
                    Layanan
                </a>
            </li>
            <li>
                <a href="order.php" class="nav-link <?= ($current_page ?? '') === 'order' ? 'active' : '' ?>">
                    Order
                </a>
            </li>
            <li>
                <a href="index.php#cara-order" class="nav-link">
                    Cara Order
                </a>
            </li>
            <li>
                <a href="index.php#kontak" class="nav-link">
                    Kontak
                </a>
            </li>
            <li class="nav-user">
                <span class="nav-user-name"><?= htmlspecialchars($loggedInName ?? 'User') ?></span>
                <a href="logout.php" class="btn-logout" title="Logout">
                    <i class="fas fa-right-from-bracket"></i> Keluar
                </a>
            </li>
        </ul>
    </div>
</nav>

<script>
const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');

navToggle.addEventListener('click', function() {
    const isOpen = navLinks.classList.toggle('active');
    this.classList.toggle('active', isOpen);
    this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
});

document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        navToggle.classList.remove('active');
        navLinks.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
    });
});

window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    navbar.classList.toggle('scrolled', window.scrollY > 10);
});
</script>
