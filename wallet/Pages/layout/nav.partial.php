<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo WEBROOT; ?>/wallet/index">
            <i class="bi bi-wallet2"></i> Gestion Wallet
        </a>
        <div class="navbar-nav ms-auto">
            <span class="nav-link text-white">
                <i class="bi bi-person-circle"></i>
                <?php echo $_SESSION['user']->getLogin(); ?>
            </span>
            <a class="nav-link text-warning" href="<?php echo WEBROOT; ?>/auth/logout">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </div>
    </div>
</nav>
