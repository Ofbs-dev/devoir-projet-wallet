<?php
namespace App\Service;

use App\Entity\WalletEntity;
use App\Entity\TransactionEntity;
use App\Repository\WalletRepository;
use App\Repository\TransactionRepository;

final class WalletService
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    // Créer wallet
    public static function creerWallet(WalletEntity $wallet): bool
    {
        $repo = new WalletRepository();
        return $repo->insert($wallet) > 0;
    }

    public static function telephoneExiste(string $telephone): bool
    {
        $repo = new WalletRepository();
        return $repo->telephoneExiste($telephone);
    }

    public static function codeExiste(string $code): bool
    {
        $repo = new WalletRepository();
        return $repo->codeExiste($code);
    }

    // Trouver un wallet par téléphone
    public static function trouverParTelephone(string $telephone): ?WalletEntity
    {
        $repo = new WalletRepository();
        return $repo->selectByTelephone($telephone);
    }

    // Faire un dépôt
    public static function faireDept(string $telephone, float $montant): array
    {
        $walletRepo = new WalletRepository();
        $txRepo     = new TransactionRepository();

        $wallet = $walletRepo->selectByTelephone($telephone);
        if ($wallet === null) {
            return ['succes' => false, 'message' => "Aucun wallet trouvé pour ce numéro."];
        }

        // Mettre à jour le solde
        $nouveauSolde = $wallet->getSolde() + $montant;
        $walletRepo->mettreAJourSolde($wallet->getId(), $nouveauSolde);

        // Enregistrer la transaction
        $transaction = new TransactionEntity();
        $transaction->setCode(genererCode("DEP"));
        $transaction->setMontant($montant);
        $transaction->setDateHeure(date("Y-m-d H:i:s"));
        $transaction->setType("DEPOT");
        $transaction->setWalletId($wallet->getId());
        $txRepo->insert($transaction);

        return ['succes' => true, 'message' => "Dépôt de " . number_format($montant, 0, ',', ' ') . " FCFA effectué avec succès."];
    }

    // Faire un retrait
    public static function faireRetrait(string $telephone, float $montant): array
    {
        $walletRepo = new WalletRepository();
        $txRepo     = new TransactionRepository();

        $wallet = $walletRepo->selectByTelephone($telephone);
        if ($wallet === null) {
            return ['succes' => false, 'message' => "Aucun wallet trouvé pour ce numéro."];
        }

        $frais       = min($montant * 0.01, 5000);
        $totalDebite = $montant + $frais;

        if ($totalDebite > $wallet->getSolde()) {
            return ['succes' => false, 'message' => "Solde insuffisant. Solde disponible : " . number_format($wallet->getSolde(), 0, ',', ' ') . " FCFA, Total à débiter (montant + frais) : " . number_format($totalDebite, 0, ',', ' ') . " FCFA."];
        }

        // Mettre à jour le solde
        $nouveauSolde = $wallet->getSolde() - $totalDebite;
        $walletRepo->mettreAJourSolde($wallet->getId(), $nouveauSolde);

        // Enregistrer la transaction 
        $transaction = new TransactionEntity();
        $transaction->setCode(genererCode("RET"));
        $transaction->setMontant($montant);
        $transaction->setDateHeure(date("Y-m-d H:i:s"));
        $transaction->setType("RETRAIT");
        $transaction->setWalletId($wallet->getId());
        $txRepo->insert($transaction);

        return ['succes' => true, 'message' => "Retrait de " . number_format($montant, 0, ',', ' ') . " FCFA effectué. Frais : " . number_format($frais, 0, ',', ' ') . " FCFA."];
    }

    // Lister toutes les transactions
    public static function listerTransactions(): array
    {
        $txRepo = new TransactionRepository();
        return $txRepo->selectAllAvecWallet();
    }
}
