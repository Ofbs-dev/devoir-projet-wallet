<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\WalletEntity;

class WalletRepository extends Repository
{
    public function __construct()
    {
        parent::__construct();
        $this->tableName = "wallets";
        $this->classeName = "App\\Entity\\WalletEntity";
    }

    public function insert(WalletEntity $wallet): int
    {
        try {
            $this->openConnexion();
            $sql = "INSERT INTO " . $this->tableName . " (code, nom, prenom, telephone, solde) VALUES (:code, :nom, :prenom, :telephone, :solde)";
            $stm = $this->pdo->prepare($sql);
            $stm->execute([
                ':code'      => $wallet->getCode(),
                ':nom'       => $wallet->getNom(),
                ':prenom'    => $wallet->getPrenom(),
                ':telephone' => $wallet->getTelephone(),
                ':solde'     => $wallet->getSolde(),
            ]);
            $this->closeConnexion();
            return $stm->rowCount();
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return 0;
        }
    }

    public function selectByTelephone(string $telephone): ?WalletEntity
    {
        try {
            $this->openConnexion();
            $sql = "SELECT * FROM " . $this->tableName . " WHERE telephone = :telephone";
            $stm = $this->pdo->prepare($sql);
            $stm->execute([':telephone' => $telephone]);
            $stm->setFetchMode(\PDO::FETCH_CLASS, $this->classeName);
            $this->closeConnexion();
            $result = $stm->fetch();
            return $result === false ? null : $result;
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return null;
        }
    }

    public function selectByCode(string $code): ?WalletEntity
    {
        try {
            $this->openConnexion();
            $sql = "SELECT * FROM " . $this->tableName . " WHERE code = :code";
            $stm = $this->pdo->prepare($sql);
            $stm->execute([':code' => $code]);
            $stm->setFetchMode(\PDO::FETCH_CLASS, $this->classeName);
            $this->closeConnexion();
            $result = $stm->fetch();
            return $result === false ? null : $result;
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return null;
        }
    }

    public function mettreAJourSolde(int $walletId, float $nouveauSolde): int
    {
        try {
            $this->openConnexion();
            $sql = "UPDATE " . $this->tableName . " SET solde = :solde WHERE id = :id";
            $stm = $this->pdo->prepare($sql);
            $stm->execute([':solde' => $nouveauSolde, ':id' => $walletId]);
            $this->closeConnexion();
            return $stm->rowCount();
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return 0;
        }
    }

    public function telephoneExiste(string $telephone): bool
    {
        $this->openConnexion();
        $sql = "SELECT COUNT(*) FROM " . $this->tableName . " WHERE telephone = :telephone";
        $stm = $this->pdo->prepare($sql);
        $stm->execute([':telephone' => $telephone]);
        $count = $stm->fetchColumn();
        $this->closeConnexion();
        return $count > 0;
    }

    public function codeExiste(string $code): bool
    {
        $this->openConnexion();
        $sql = "SELECT COUNT(*) FROM " . $this->tableName . " WHERE code = :code";
        $stm = $this->pdo->prepare($sql);
        $stm->execute([':code' => $code]);
        $count = $stm->fetchColumn();
        $this->closeConnexion();
        return $count > 0;
    }
}
