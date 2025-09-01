<?php
class Auth
{
    public static function login($email, $senha)
    {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ? AND ativo = 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome_completo'];
            $_SESSION['user_nivel'] = $user['nivel'];
            return true;
        }
        return false;
    }

    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin()
    {
        return self::check() && $_SESSION['user_nivel'] === 'admin';
    }

    public static function logout()
    {
        session_destroy();
    }

    public static function user()
    {
        return self::check() ? [
            'id' => $_SESSION['user_id'],
            'nome' => $_SESSION['user_nome'],
            'nivel' => $_SESSION['user_nivel']
        ] : null;
    }
}
