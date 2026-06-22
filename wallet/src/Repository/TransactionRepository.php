<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\TransactionEntity;

class TransactionRepository extends Repository
{
    public function __construct()
    {
        parent::__construct();
        $this->tableName = "transactions";
        $this->classeName = "App\\Entity\\TransactionEntity";
    }

    public function insert(TransactionEntity $transaction): int
    {
        try {
            $this->openConnexion();
            $sql = "INSERT INTO " . $this->tableName . " (code, montant, date_heure, type, wallet_id) VALUES (:code, :montant, :date_heure, :type, :wallet_id)";
            $stm = $this->pdo->prepare($sql);
            $stm->execute([
                ':code'       => $transaction->getCode(),
                ':montant'    => $transaction->getMontant(),
                ':date_heure' => $transaction->getDateHeure(),
                ':type'       => $transaction->getType(),
                ':wallet_id'  => $transaction->getWalletId(),
            ]);
            $this->closeConnexion();
            return $stm->rowCount();
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return 0;
        }
    }

    public function selectAllAvecWallet(): array
    {
        try {
            $this->openConnexion();
            $sql = "SELECT t.*, w.nom, w.prenom, w.telephone 
                    FROM " . $this->tableName . " t
                    JOIN wallets w ON t.wallet_id = w.id
                    ORDER BY t.date_heure DESC";
            $stm = $this->pdo->prepare($sql);
            $stm->execute();
            $this->closeConnexion();
            return $stm->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return [];
        }
    }
}
