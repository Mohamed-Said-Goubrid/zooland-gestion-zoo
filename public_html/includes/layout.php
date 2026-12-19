<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

function render_header(string $title): void
{
    $user = current_user();
    $flash = consume_flash();
    $currentPage = basename($_SERVER['PHP_SELF'] ?? '');
    $isHome = $currentPage === 'index.php';
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> - Zoo'land 2026</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="<?php echo $isHome ? 'is-home-page' : ''; ?>">
<header class="topbar">
    <div>
        <h1>Zoo'land 2026</h1>
        <p class="subtitle">Accueil visiteurs et espace personnel</p>
    </div>

    <div class="topbar-actions">
        <?php if ($user && !$isHome): ?>
            <button type="button" class="menu-toggle-btn topbar-menu-btn" onclick="openSidebarMenu()" aria-label="Ouvrir le menu">
                ☰
            </button>
        <?php endif; ?>

        <div class="userbox">
            <?php if ($user): ?>
                <strong><?php echo e($user['prenom'] . ' ' . $user['nom']); ?></strong><br>
                <span><?php echo e($user['id']); ?></span>
            <?php else: ?>
                <a class="btn light" href="login.php">Connexion personnel</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php if ($user): ?>
    <div class="menu-overlay" onclick="closeSidebarMenu()"></div>

    <nav class="sidebar">
        <div class="sidebar-close-row">
            <button type="button" class="menu-close-btn" onclick="closeSidebarMenu()" aria-label="Fermer le menu">
                ✕
            </button>
        </div>

        <a href="index.php">Accueil public</a>
        <a href="dashboard.php">Mon espace</a>
        <?php if (current_user_can('animals_read')): ?><a href="search_animals.php">Animaux</a><?php endif; ?>
        <?php if (current_user_can('care_read')): ?><a href="soins_par_animal.php">Soins et nourriture</a><?php endif; ?>
        <?php if (current_user_can('staff_read')): ?><a href="search_personnel.php">Personnels</a><?php endif; ?>
        <?php if (current_user_can('reports')): ?><a href="historique_emplois.php">Historique emplois</a><?php endif; ?>
        <?php if (current_user_can('reports')): ?><a href="compatibilite.php">Compatibilité espèces</a><?php endif; ?>
        <?php if (current_user_can('ca_read')): ?><a href="boutique_ca.php">Chiffre d'affaires</a><?php endif; ?>
        <?php if (current_user_can('repairs_read')): ?><a href="reparations.php">Réparations</a><?php endif; ?>
                <a href="public_animals.php">Animaux côté visiteurs</a>
        <a href="parrainage_form.php">Parrainage visiteurs</a>
        <a href="change_password.php">Changer mot de passe</a>
        <a href="logout.php">Déconnexion</a>
    </nav>
<?php endif; ?>

<div class="layout">
    <main class="content">
        <?php if ($flash): ?>
            <div class="flash <?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
        <?php endif; ?>
<?php
}

function render_footer(): void
{
    ?>
    </main>
</div>

<script>
function openSidebarMenu() {
    document.body.classList.add('menu-open');
}
function closeSidebarMenu() {
    document.body.classList.remove('menu-open');
}
</script>
</body>
</html>
<?php
}
?>
