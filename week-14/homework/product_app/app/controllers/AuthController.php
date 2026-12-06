<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Auth;
use App\Core\RateLimiter;
use App\Models\UserModel;

class AuthController extends Controller {
    public function login(): void { $this->loginForm('',false,[]); }
    private function loginForm(string $identity,bool $remember,array $errors): void {
        $this->view('auth/login',compact('identity','remember','errors')+['title'=>'Sign in']);
    }
    public function authenticate(): void {
        $this->checkPost();
        $identity=input($_POST,'identity'); $remember=isset($_POST['remember']);
        $outcome=RateLimiter::attempt($_SERVER['REMOTE_ADDR']??'unknown',static function () use ($identity) {
            $model=new UserModel();
            $user=strpos($identity,'@')!==false ? $model->findByEmail($identity) : $model->findByUsername($identity);
            // A dummy hash avoids skipping verification for unknown users.
            $hash=$user['password']??'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
            $valid=password_verify(passwordInput('password'),$hash);
            return $user && $valid ? $user : null;
        });
        if ($outcome['wait']>0) {
            http_response_code(429);
            header('Retry-After: '.(int)$outcome['wait']);
            $minutes=(int)ceil($outcome['wait']/60);
            $this->loginForm($identity,$remember,['Too many login attempts. Please try again in '.$minutes.' minute(s).']); return;
        }
        $user=$outcome['user'];
        if (!$user) { $this->loginForm($identity,$remember,['Invalid username, email or password.']); return; }
        Auth::login($user,$remember);
        $this->redirect('products','Welcome, '.$user['username'].'!');
    }
    public function register(): void { $this->registerForm('','',[]); }
    private function registerForm(string $username,string $email,array $errors): void {
        $this->view('auth/register',compact('username','email','errors')+['title'=>'Create account']);
    }
    public function store(): void {
        $this->checkPost(); $model=new UserModel();
        $username=input($_POST,'username'); $email=input($_POST,'email');
        $password=passwordInput('password'); $confirm=passwordInput('confirm'); $errors=[];
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/D',$username)) $errors[]='Username must be 3–50 characters (letters, numbers, dots, hyphens or underscores).';
        elseif ($model->findByUsername($username)) $errors[]='Username is already in use.';
        if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>100) $errors[]='Enter a valid email address (maximum 100 characters).';
        elseif ($model->findByEmail($email)) $errors[]='Email is already in use.';
        if (!validPassword($password)) $errors[]='Password must be at least 8 characters and at most 72 bytes.';
        if ($password!==$confirm) $errors[]='Passwords must match.';
        if ($errors) { $this->registerForm($username,$email,$errors); return; }
        try { $model->create($username,$email,password_hash($password,PASSWORD_DEFAULT)); }
        catch (\PDOException $e) { if ($e->getCode()!=='23000') throw $e; $this->registerForm($username,$email,['Username or email is already in use.']); return; }
        $this->redirect('login','Registration successful. Please sign in.');
    }
    public function logout(): void {
        $this->checkPost(); Auth::logout();
        // Create a fresh anonymous session only for the one-time message.
        session_id(''); session_start(); session_regenerate_id(true);
        $this->redirect('login','You have signed out successfully.');
    }
}
