<?php
class LogoutController {

    public function index() {
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION['user']);

        header("Location: /2handhub/publics/index.php?folder=user&controller=home&action=index");
        exit();
    }
}
