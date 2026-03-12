<?php
// AuthController.php (Controller)
class AuthController {
    public function login($postData) {
        $usuarios = User::all();

        foreach ($usuarios as $u) {
            if ($u['email'] === $postData['email'] && $u['senha'] === $postData['senha']) {
                return "Bem-vindo, " . $u['nome'] . "!";
            }
        }
        return "E-mail ou senha incorretos.";
    }
}

?>