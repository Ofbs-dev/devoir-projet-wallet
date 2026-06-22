<?php
namespace App\Controller;

use App\Core\Controller;
use App\Core\Validator;
use App\Entity\WalletEntity;
use App\Service\WalletService;

class WalletController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // Page principale
    public function index(): void
    {
        $this->requireAuth();
        $transactions = WalletService::listerTransactions();
        $this->render("wallet/index.php", [
            "transactions" => $transactions,
            "errors"       => [],
            "success"      => "",
        ]);
    }

    //Créer un wallet
    public function creerWallet(): void
    {
        $this->requireAuth();
        Validator::reset();

        $code      = trim($_POST['code'] ?? '');
        $nom       = trim($_POST['nom'] ?? '');
        $prenom    = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $solde     = floatval($_POST['solde'] ?? 0);

        // Règles de validation
        Validator::isEmpty($code, "code", "Le code est obligatoire.");
        Validator::isEmpty($nom, "nom", "Le nom est obligatoire.");
        Validator::isEmpty($prenom, "prenom", "Le prénom est obligatoire.");
        Validator::isEmpty($telephone, "telephone", "Le téléphone est obligatoire.");
        Validator::isPositifOuNul($solde, "solde", "Le solde doit être positif ou nul.");

        if (Validator::validated()) {
            if (WalletService::codeExiste($code)) {
                Validator::addError("code", "Ce code wallet existe déjà.");
            }
            if (WalletService::telephoneExiste($telephone)) {
                Validator::addError("telephone", "Ce numéro de téléphone est déjà utilisé.");
            }
        }

        $transactions = WalletService::listerTransactions();

        if (!Validator::validated()) {
            $this->render("wallet/index.php", [
                "transactions" => $transactions,
                "errors"       => Validator::getErrors(),
                "success"      => "",
                "old"          => $_POST,
                "section"      => "creation",
            ]);
            return;
        }

        $wallet = new WalletEntity();
        $wallet->setCode($code);
        $wallet->setNom($nom);
        $wallet->setPrenom($prenom);
        $wallet->setTelephone($telephone);
        $wallet->setSolde($solde);

        WalletService::creerWallet($wallet);

        $this->render("wallet/index.php", [
            "transactions" => WalletService::listerTransactions(),
            "errors"       => [],
            "success"      => "Wallet créé avec succès pour $prenom $nom.",
            "section"      => "creation",
        ]);
    }

    //  Faire un dépôt
    public function faireDept(): void
    {
        $this->requireAuth();
        Validator::reset();

        $telephone = trim($_POST['telephone_depot'] ?? '');
        $montant   = floatval($_POST['montant_depot'] ?? 0);

        Validator::isEmpty($telephone, "telephone_depot", "Le numéro de téléphone est obligatoire.");
        Validator::isPositif($montant, "montant_depot", "Le montant doit être strictement positif.");

        $transactions = WalletService::listerTransactions();

        if (!Validator::validated()) {
            $this->render("wallet/index.php", [
                "transactions" => $transactions,
                "errors"       => Validator::getErrors(),
                "success"      => "",
                "old"          => $_POST,
                "section"      => "depot",
            ]);
            return;
        }

        $resultat = WalletService::faireDept($telephone, $montant);

        $this->render("wallet/index.php", [
            "transactions" => WalletService::listerTransactions(),
            "errors"       => $resultat['succes'] ? [] : ["depot_error" => $resultat['message']],
            "success"      => $resultat['succes'] ? $resultat['message'] : "",
            "section"      => "depot",
        ]);
    }

    // Faire un retrait
    public function faireRetrait(): void
    {
        $this->requireAuth();
        Validator::reset();

        $telephone = trim($_POST['telephone_retrait'] ?? '');
        $montant   = floatval($_POST['montant_retrait'] ?? 0);

        Validator::isEmpty($telephone, "telephone_retrait", "Le numéro de téléphone est obligatoire.");
        Validator::isPositif($montant, "montant_retrait", "Le montant doit être strictement positif.");

        $transactions = WalletService::listerTransactions();

        if (!Validator::validated()) {
            $this->render("wallet/index.php", [
                "transactions" => $transactions,
                "errors"       => Validator::getErrors(),
                "success"      => "",
                "old"          => $_POST,
                "section"      => "retrait",
            ]);
            return;
        }

        $resultat = WalletService::faireRetrait($telephone, $montant);

        $this->render("wallet/index.php", [
            "transactions" => WalletService::listerTransactions(),
            "errors"       => $resultat['succes'] ? [] : ["retrait_error" => $resultat['message']],
            "success"      => $resultat['succes'] ? $resultat['message'] : "",
            "section"      => "retrait",
        ]);
    }
}
