<?php
// Récupérer le nombre de notifications
$stmt = $pdo->query("SELECT COUNT(*) as count FROM contact_messages WHERE lu = FALSE");
$notifications_count = $stmt->fetch()['count'];
?>
<header class="admin-header">
    <div class="header-left">
        <h1><?php echo ucfirst(str_replace(['.php', '-'], [' ', ' '], basename($_SERVER['PHP_SELF']))); ?></h1>
    </div>

    <div class="header-right">
        <!-- Notifications -->
        <div class="header-notifications">
            <i class="fas fa-bell notification-icon"></i>
            <?php if ($notifications_count > 0): ?>
            <span class="notification-badge"><?php echo $notifications_count; ?></span>
            <?php endif; ?>
        </div>

        <!-- User Info -->
        <div class="header-user">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['admin_nom'] ?? 'A', 0, 1)); ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?php echo $_SESSION['admin_nom'] ?? 'Admin'; ?></div>
                <div class="user-role">Administrateur</div>
            </div>
        </div>
    </div>
</header>
