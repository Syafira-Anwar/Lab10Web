<?php
class Auth {
    public static function start() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
            session_start();
        }
        $_SESSION["token"] ??= bin2hex(random_bytes(16));
    }
    public static function user() { return $_SESSION["user"] ?? null; }
    public static function login(Database $db, $email, $password) {
        $u = $db->get("users", "email", $email);
        if (!$u || !password_verify($password, $u["password"] ?? "")) return false;
        session_regenerate_id(true);
        $_SESSION["user"] = ["id" => $u["id"], "nama" => $u["nama"], "role" => $u["role"] ?? "user"];
        return true;
    }
    public static function logout() { $_SESSION = []; session_destroy(); }
}
