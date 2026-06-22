<?php
namespace App\Controller;

use App\Core\Controller;
use App\Service\UserService;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login(): void
    {
        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $login         = trim($_POST['login'] ?? '');
            $passwordClair = trim($_POST['password'] ?? '');

            $userConnect = UserService::seConnecter($login);

            if ($userConnect != null && $userConnect->getPassword() == $passwordClair) {
                $_SESSION['user'] = $userConnect;
                $this->redirectUrl('wallet/index');
                exit;
            } else {
                $errors['error_connection'] = "Login ou mot de passe incorrect.";
            }
        }

        $this->render("auth/form.login.php", ["errors" => $errors]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        $this->redirectUrl('auth/login');
    }
}
