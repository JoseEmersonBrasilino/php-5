<?php
// User.php (Model)
class User {
    public static function all() {
        return [
            ['nome' => 'João', 'email' => 'joao@email.com', 'senha' => '123'],
            ['nome' => 'Maria', 'email' => 'maria@email.com', 'senha' => '456']
        ];
    }
}
?>