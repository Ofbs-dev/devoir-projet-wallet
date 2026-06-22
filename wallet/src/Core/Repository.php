<?php
namespace App\Core;

abstract class Repository
{
    protected ?\PDO $pdo = null;
    protected string $tableName;
    protected string $classeName;

    protected function __construct() {}

    protected function openConnexion(): void
    {
        $hote          = "127.0.0.1";
        $port          = "3306";       // Port MySQL par défaut sur XAMPP Windows
        $userMysql     = "root";
        $passwordMysql = "";           // XAMPP Windows : pas de mot de passe par défaut
        $bdName        = "gestion_wallet";

        try {
            if ($this->pdo == null) {
                $this->pdo = new \PDO(
                    "mysql:host=$hote;port=$port;dbname=$bdName;charset=utf8mb4",
                    $userMysql,
                    $passwordMysql
                );
                // Afficher les erreurs PDO comme des exceptions
                $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            }
        } catch (\PDOException $e) {
            die("Connexion échouée : " . $e->getMessage());
        }
    }

    protected function closeConnexion(): void
    {
        $this->pdo = null;
    }

    public function selectAll(): array
    {
        try {
            $this->openConnexion();
            $sql  = "SELECT * FROM " . $this->tableName;
            $stm  = $this->pdo->prepare($sql);
            $stm->execute();
            $this->closeConnexion();
            return $stm->fetchAll(\PDO::FETCH_CLASS, $this->classeName);
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return [];
        }
    }

    public function selectById(int $id): object|null
    {
        try {
            $this->openConnexion();
            $sql  = "SELECT * FROM " . $this->tableName . " WHERE id = :id";
            $stm  = $this->pdo->prepare($sql);
            $stm->execute([":id" => $id]);
            $stm->setFetchMode(\PDO::FETCH_CLASS, $this->classeName);
            $this->closeConnexion();
            $result = $stm->fetch();
            return $result === false ? null : $result;
        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return null;
        }
    }
}
