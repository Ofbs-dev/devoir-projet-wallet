<?php require_once(dirname(__DIR__)) . "/layout/header.partial.php"; ?>
<body style="background-color: #f5f5f5;">

<?php require_once(dirname(__DIR__)) . "/layout/nav.partial.php"; ?>

<?php
$errors       = $viewData['errors']       ?? [];
$success      = $viewData['success']      ?? "";
$transactions = $viewData['transactions'] ?? [];
$old          = $viewData['old']          ?? [];
$section      = $viewData['section']      ?? "";
?>

<main class="container mt-4">

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        // Création de Wallet
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-plus-circle"></i> Créer un Wallet
                </div>
                <div class="card-body">
                    <form action="<?php echo WEBROOT; ?>/wallet/creer" method="POST">

                        <div class="mb-2">
                            <label class="form-label">Code Wallet</label>
                            <input type="text" name="code" class="form-control <?php echo isset($errors['code']) && $section=='creation' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['code'] ?? ''); ?>"/>
                            <?php if (isset($errors['code']) && $section == 'creation'): ?>
                                <div class="invalid-feedback"><?php echo $errors['code']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control <?php echo isset($errors['nom']) && $section=='creation' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['nom'] ?? ''); ?>"/>
                            <?php if (isset($errors['nom']) && $section == 'creation'): ?>
                                <div class="invalid-feedback"><?php echo $errors['nom']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control <?php echo isset($errors['prenom']) && $section=='creation' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['prenom'] ?? ''); ?>"/>
                            <?php if (isset($errors['prenom']) && $section == 'creation'): ?>
                                <div class="invalid-feedback"><?php echo $errors['prenom']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control <?php echo isset($errors['telephone']) && $section=='creation' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['telephone'] ?? ''); ?>"/>
                            <?php if (isset($errors['telephone']) && $section == 'creation'): ?>
                                <div class="invalid-feedback"><?php echo $errors['telephone']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Solde initial (FCFA)</label>
                            <input type="number" name="solde" class="form-control <?php echo isset($errors['solde']) && $section=='creation' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['solde'] ?? '0'); ?>" min="0" step="1"/>
                            <?php if (isset($errors['solde']) && $section == 'creation'): ?>
                                <div class="invalid-feedback"><?php echo $errors['solde']; ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-plus-lg"></i> Créer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        // Dépôt & Retrait              
        <div class="col-md-4">

            <!-- Formulaire Dépôt -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-arrow-down-circle"></i> Faire un Dépôt
                </div>
                <div class="card-body">
                    <?php if (isset($errors['depot_error'])): ?>
                        <div class="alert alert-danger small"><?php echo $errors['depot_error']; ?></div>
                    <?php endif; ?>

                    <form action="<?php echo WEBROOT; ?>/wallet/depot" method="POST">
                        <div class="mb-2">
                            <label class="form-label">Numéro de téléphone</label>
                            <input type="text" name="telephone_depot"
                                   class="form-control <?php echo isset($errors['telephone_depot']) && $section=='depot' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['telephone_depot'] ?? ''); ?>"/>
                            <?php if (isset($errors['telephone_depot']) && $section == 'depot'): ?>
                                <div class="invalid-feedback"><?php echo $errors['telephone_depot']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Montant (FCFA)</label>
                            <input type="number" name="montant_depot"
                                   class="form-control <?php echo isset($errors['montant_depot']) && $section=='depot' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['montant_depot'] ?? ''); ?>" min="1" step="1"/>
                            <?php if (isset($errors['montant_depot']) && $section == 'depot'): ?>
                                <div class="invalid-feedback"><?php echo $errors['montant_depot']; ?></div>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-arrow-down-circle"></i> Déposer
                        </button>
                    </form>
                </div>
            </div>

            // Formulaire Retrait 
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <i class="bi bi-arrow-up-circle"></i> Faire un Retrait
                </div>
                <div class="card-body">
                    <?php if (isset($errors['retrait_error'])): ?>
                        <div class="alert alert-danger small"><?php echo $errors['retrait_error']; ?></div>
                    <?php endif; ?>

                    <form action="<?php echo WEBROOT; ?>/wallet/retrait" method="POST">
                        <div class="mb-2">
                            <label class="form-label">Numéro de téléphone</label>
                            <input type="text" name="telephone_retrait"
                                   class="form-control <?php echo isset($errors['telephone_retrait']) && $section=='retrait' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['telephone_retrait'] ?? ''); ?>"/>
                            <?php if (isset($errors['telephone_retrait']) && $section == 'retrait'): ?>
                                <div class="invalid-feedback"><?php echo $errors['telephone_retrait']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Montant (FCFA)</label>
                            <input type="number" name="montant_retrait"
                                   class="form-control <?php echo isset($errors['montant_retrait']) && $section=='retrait' ? 'is-invalid' : ''; ?>"
                                   value="<?php echo htmlspecialchars($old['montant_retrait'] ?? ''); ?>" min="1" step="1"/>
                            <?php if (isset($errors['montant_retrait']) && $section == 'retrait'): ?>
                                <div class="invalid-feedback"><?php echo $errors['montant_retrait']; ?></div>
                            <?php endif; ?>
                        </div>
                        <p class="text-muted small"><i class="bi bi-info-circle"></i> Frais : 1% du montant, plafonné à 5 000 FCFA</p>
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-arrow-up-circle"></i> Retirer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        //Table des Transactions                
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-secondary text-white">
                    <i class="bi bi-list-ul"></i> Transactions
                    <span class="badge bg-light text-dark ms-1"><?php echo count($transactions); ?></span>
                </div>
                <div class="card-body p-0" style="overflow-y:auto; max-height: 520px;">
                    <?php if (empty($transactions)): ?>
                        <p class="text-muted text-center mt-3">Aucune transaction.</p>
                    <?php else: ?>
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>Code</th>
                                    <th>Titulaire</th>
                                    <th>Type</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $tx): ?>
                                    <tr>
                                        <td><small><?php echo htmlspecialchars($tx['code']); ?></small></td>
                                        <td><small><?php echo htmlspecialchars($tx['prenom'] . ' ' . $tx['nom']); ?></small></td>
                                        <td>
                                            <?php if ($tx['type'] == 'DEPOT'): ?>
                                                <span class="badge bg-success">Dépôt</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Retrait</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?php echo number_format($tx['montant'], 0, ',', ' '); ?> F</small></td>
                                        <td><small><?php echo date('d/m/Y H:i', strtotime($tx['date_heure'])); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</main>

<?php require_once(dirname(__DIR__)) . "/layout/footer.partial.php"; ?>
