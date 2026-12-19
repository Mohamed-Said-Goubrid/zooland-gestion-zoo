<?php
require_once __DIR__ . '/includes/layout.php';
$conn = db_connect();
$zones = db_query_all($conn, "SELECT z.id_zone, z.type AS nom_zone, COUNT(a.id_animal) AS nb_animaux
                                FROM zone z
                                LEFT JOIN Enclos e ON e.id_zone = z.id_zone
                                LEFT JOIN Animal a ON a.id_enclos = e.id_enclos
                                GROUP BY z.id_zone, z.type
                                ORDER BY z.id_zone");
$nbZoneRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM zone");
$nbAnimalsRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM Animal");
$nbSponsorsRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM Parraine");
$featuredAnimals = [
    ['label' => 'Félins', 'class' => 'felins'],
    ['label' => 'Rapaces', 'class' => 'rapaces'],
    ['label' => 'Aquatiques', 'class' => 'aquatiques'],
    ['label' => 'Primates', 'class' => 'primates'],
];
db_close($conn);
render_header('Accueil');
?>
<style>
.topbar{
    display: none !important;
}
</style>
<?php
?>
<div class="home-page">
    <section class="home-hero">
        <div class="home-nav">
            <div class="brand-block">
                <div class="brand-logo">🦁</div>
                <div>
                    <div class="brand-title">ZOO’LAND 2026</div>
                    <div class="brand-subtitle">PRÉSERVER · PROTÉGER · S'ÉMERVEILLER</div>
                </div>
            </div>
            <div class="home-nav-links">
                <a href="index.php" class="active">Accueil</a>
                <a href="public_animals.php">Les animaux</a>
                <a href="parrainage_form.php">Parrainage</a>
                <a href="#infos">Infos pratiques</a>
                <a href="<?php echo current_user() ? 'dashboard.php' : 'login.php'; ?>" class="nav-login">Connexion personnel</a>
                <?php if (current_user()): ?>
                    <button type="button" class="menu-toggle-btn nav-menu-btn" onclick="openSidebarMenu()" aria-label="Ouvrir le menu">
                        ☰
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-panel">
            <div class="hero-copy glass-panel">
                <span class="eyebrow">🐾 BIENVENUE</span>
                <h2>Bienvenue sur <br>Zoo’land <span>2026</span></h2>
                <p>Partez à la découverte d'animaux fascinants, soutenez leur protection et vivez une expérience unique au cœur de la nature.</p>
                <div class="actions">
                    <a class="btn hero-btn" href="public_animals.php">🐾 Voir les animaux</a>
                    <a class="btn outline-btn" href="parrainage_form.php">❤ Devenir parrain</a>
                </div>
            </div>
            <div class="hero-info glass-panel" id="infos">
                <div class="hero-info-icon">🕘</div>
                <p class="mini-title">LE ZOO EST OUVERT</p>
                <p>Tous les jours</p>
                <p class="hero-hours">09h00 - 18h30</p>
                <a href="public_animals.php">Plan & accès →</a>
            </div>
        </div>
    </section>

    <section class="home-stats-band">
        <div class="big-stat">
            <div class="stat-icon">🍃</div>
            <div>
                <strong><?php echo e($nbZoneRow['NB']); ?></strong>
                <span>zones thématiques</span>
            </div>
        </div>
        <div class="big-stat">
            <div class="stat-icon">🐾</div>
            <div>
                <strong><?php echo e($nbAnimalsRow['NB']); ?></strong>
                <span>animaux protégés</span>
            </div>
        </div>
        <div class="big-stat">
            <div class="stat-icon">❤</div>
            <div>
                <strong><?php echo e($nbSponsorsRow['NB']); ?></strong>
                <span>parrainages actifs</span>
            </div>
        </div>
    </section>

    <section class="zone-strip card-zone-strip">
        <h3>Répartition des animaux par zone</h3>
        <div class="zone-strip-grid">
            <?php foreach ($zones as $zone): ?>
                <div class="zone-pill">
                    <strong><?php echo e($zone['NB_ANIMAUX']); ?></strong>
                    <span><?php echo e($zone['NOM_ZONE']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-feature-grid">
        <article class="feature-card cream-card">
            <div class="feature-title-row">
                <span class="feature-icon">🐾</span>
                <div>
                    <h3>Explorer nos animaux</h3>
                    <p>Découvrez les espèces qui nous entourent</p>
                </div>
            </div>
            <div class="animal-categories">
                <?php foreach ($featuredAnimals as $item): ?>
                    <div class="animal-category <?php echo e($item['class']); ?>">
                        <div class="animal-thumb"></div>
                        <span><?php echo e($item['label']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="text-link" href="public_animals.php">Voir tous les animaux →</a>
        </article>

        <article class="feature-card cream-card sponsor-card">
            <div class="feature-title-row">
                <span class="feature-icon heart">❤</span>
                <div>
                    <h3>Devenez parrain d’un animal</h3>
                    <p>Un geste concret pour la protection des espèces</p>
                </div>
            </div>
            <ul class="benefits-list">
                <li>Photo de votre filleul</li>
                <li>Visite gratuite du zoo</li>
                <li>Certificat de parrainage personnalisé</li>
            </ul>
            <a class="btn hero-btn" href="parrainage_form.php">Réserver un parrainage →</a>
        </article>
    </section>

    <section class="dual-access-band">
        <div class="access-card access-visitors">
            <div>
                <h3>Espace visiteurs</h3>
                <p>Consultez les animaux, réservez un parrainage et préparez votre visite.</p>
            </div>
            <a class="btn outline-btn light-outline" href="public_animals.php">Accéder à l'espace visiteurs →</a>
        </div>
        <div class="access-card access-staff">
            <div>
                <h3>Espace personnel du zoo</h3>
                <p>Chaque membre du personnel accède à ses fonctionnalités selon son rôle et ses droits.</p>
            </div>
            <a class="btn hero-btn" href="login.php">Se connecter →</a>
        </div>
    </section>
</div>
<?php render_footer(); ?>
