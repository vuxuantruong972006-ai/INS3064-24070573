<?php
namespace App\Core;
use App\Models\UserModel;

final class Auth {
    private const COOKIE = 'hw15_remember_me';
    private static ?array $current = null;
    private static bool $checked = false;
    private static function cookieOptions(int $expires): array {
        return ['expires'=>$expires, 'path'=>cookiePath(), 'secure'=>isHttps(), 'httponly'=>true, 'samesite'=>'Lax'];
    }
    public static function login(array $user, bool $remember = false): void {
        session_regenerate_id(true);
        $_SESSION = ['user_id'=>(int)$user['id'], 'username'=>$user['username'], 'auth_stamp'=>hash('sha256',$user['password']), 'last_activity'=>time()];
        self::$current = $user; self::$checked = true;
        if ($remember) self::rememberMe((int)$user['id']);
        else { (new UserModel())->clearRememberToken((int)$user['id']); self::forgetCookie(); }
    }
    public static function rememberMe(int $id): void {
        $token = bin2hex(random_bytes(32));
        $expires = time() + 86400 * 30;
        (new UserModel())->setRememberToken($id, hash('sha256',$token), gmdate('Y-m-d H:i:s',$expires));
        setcookie(self::COOKIE,$token,self::cookieOptions($expires));
    }
    public static function validateRememberMe(): bool {
        $token = $_COOKIE[self::COOKIE] ?? '';
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D',$token)) {
            if (isset($_COOKIE[self::COOKIE])) self::forgetCookie();
            return false;
        }
        $user = (new UserModel())->findByToken(hash('sha256',$token));
        if (!$user || !hash_equals((string)$user['remember_token'],hash('sha256',$token))) { self::forgetCookie(); return false; }
        // Rotate the token after automatic login and regenerate the session ID.
        self::login($user,true);
        return true;
    }
    public static function check(): bool {
        if (self::$checked) return self::$current !== null;
        self::$checked = true;
        if (isset($_SESSION['user_id']) && time()-(int)($_SESSION['last_activity']??0)>1800) {
            self::logoutExpired();
            return false;
        }
        if (isset($_SESSION['user_id'])) {
            $user = (new UserModel())->find((int)$_SESSION['user_id']);
            if ($user && hash_equals(hash('sha256',$user['password']), (string)($_SESSION['auth_stamp']??''))) {
                self::$current=$user; $_SESSION['last_activity']=time(); return true;
            }
            $_SESSION=[];
        }
        return self::validateRememberMe();
    }
    private static function logoutExpired(): void {
        if (isset($_SESSION['user_id'])) (new UserModel())->clearRememberToken((int)$_SESSION['user_id']);
        self::forgetCookie();
        $_SESSION=[];
        session_regenerate_id(true);
        $_SESSION['flash']='Your session expired. Please sign in again.';
    }
    public static function user(): ?array { return self::check() ? self::$current : null; }
    private static function forgetCookie(): void {
        setcookie(self::COOKIE,'',self::cookieOptions(time()-3600));
        unset($_COOKIE[self::COOKIE]);
    }
    public static function logout(): void {
        if ($user=self::user()) (new UserModel())->clearRememberToken((int)$user['id']);
        self::forgetCookie();
        $_SESSION=[];
        setcookie(session_name(),'',self::cookieOptions(time()-3600));
        session_destroy();
        self::$current=null; self::$checked=true;
    }
}
