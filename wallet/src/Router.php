<?php
namespace App;

use App\Controller\AuthController;
use App\Controller\WalletController;

class Router
{
    private function __construct() {}

    public static function run(): void
    {
        $authCtrl   = new AuthController();
        $walletCtrl = new WalletController();

        $uri = strtok($_SERVER['REQUEST_URI'], '?');

        switch ($uri) {
            case '/wallet/index':
                $walletCtrl->index();
                break;
            case '/wallet/creer':
                $walletCtrl->creerWallet();
                break;
            case '/wallet/depot':
                $walletCtrl->faireDept();
                break;
            case '/wallet/retrait':
                $walletCtrl->faireRetrait();
                break;
            case '/auth/login':
                $authCtrl->login();
                break;
            case '/auth/logout':
                $authCtrl->logout();
                break;
            default:
                $authCtrl->login();
                break;
        }
    }
}
