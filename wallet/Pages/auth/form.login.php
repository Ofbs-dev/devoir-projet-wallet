<?php require_once(dirname(__DIR__)) . "/layout/header.partial.php"; ?>
<body style="background-color: #f5f5f5;">

<main>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white text-center">
                        <h5 class="mb-0"><i class="bi bi-wallet2"></i> Gestion Wallet</h5>
                    </div>
                    <div class="card-body">
                        <?php $errors = $viewData['errors'] ?? []; ?>
                        <?php if (isset($errors['error_connection'])): ?>
                            <div class="alert alert-danger"><?php echo $errors['error_connection']; ?></div>
                        <?php endif; ?>

                        <form action="<?php echo WEBROOT; ?>/auth/login" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Login</label>
                                <input type="text" name="login" class="form-control" placeholder="Votre login"/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control" placeholder="Votre mot de passe"/>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Se connecter
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 small">Login: <b>admin</b> / Mot de passe: <b>admin123</b></p>
            </div>
        </div>
    </div>
</main>

<?php require_once(dirname(__DIR__)) . "/layout/footer.partial.php"; ?>
