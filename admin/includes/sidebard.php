<?php
// Déterminer la page active
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <h2><i class="fas fa-shield-alt"></i> Admin</h2>
        <p>Panneau d'administration</p>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-item">
            <a href="index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="projets.php" class="<?php echo in_array($current_page, ['projets.php', 'projet-add.php', 'projet-edit.php']) ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i>
                <span>Projets</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="categories.php" class="<?php echo in_array($current_page, ['categories.php', 'categorie-add.php', 'categorie-edit.php']) ? 'active' : ''; ?>">
                <i class="fas fa-folder"></i>
                <span>Catégories</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="articles.php" class="<?php echo in_array($current_page, ['articles.php', 'article-add.php', 'article-edit.php']) ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i>
                <span>Articles / Blog</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="competences.php" class="<?php echo in_array($current_page, ['competences.php', 'competence-add.php', 'competence-edit.php']) ? 'active' : ''; ?>">
                <i class="fas fa-graduation-cap"></i>
                <span>Compétences</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="messages.php" class="<?php echo in_array($current_page, ['messages.php', 'message-detail.php']) ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
                <?php
                // Compter les messages non lus
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM contact_messages WHERE lu = FALSE");
                $unread_count = $stmt->fetch()['count'];
                if ($unread_count > 0):
                ?>
                <span class="badge" style="background: #ef4444; color: white; padding: 0.2rem 0.5rem; border-radius: 10px; font-size: 0.75rem; margin-left: auto;">
                    <?php echo $unread_count; ?>
                </span>
                <?php endif; ?>
            </a>
        </div>

        <div class="menu-item">
            <a href="profil.php" class="<?php echo $current_page === 'profil.php' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i>
                <span>Mon Profil</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="parametres.php" class="<?php echo $current_page === 'parametres.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </div>

        <div class="menu-item">
            <a href="../index.php" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                <span>Voir le site</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            <span>Déconnexion</span>
        </a>
    </div>
</aside>
