<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Auth;
use App\Models\UserModel;

class UserController extends Controller {
    public function profile(): void { $user=Auth::user(); $this->profileForm($user,$user['email'],[]); }
    private function profileForm(array $user,string $email,array $errors): void {
        $this->view('user/profile',compact('user','email','errors')+['title'=>'My profile']);
    }
    public function updateEmail(): void {
        $this->checkPost(); $user=Auth::user(); $email=input($_POST,'email'); $model=new UserModel(); $errors=[];
        if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>100) $errors[]='Enter a valid email address.';
        else { $other=$model->findByEmail($email); if ($other && (int)$other['id']!==(int)$user['id']) $errors[]='Email is already in use.'; }
        if ($errors) { $this->profileForm($user,$email,$errors); return; }
        try { $model->updateEmail((int)$user['id'],$email); }
        catch (\PDOException $e) { if ($e->getCode()!=='23000') throw $e; $this->profileForm($user,$email,['Email is already in use.']); return; }
        $this->redirect('profile','Email updated successfully.');
    }
    public function password(): void { $this->passwordForm([]); }
    private function passwordForm(array $errors): void { $this->view('user/change-password',compact('errors')+['title'=>'Change password']); }
    public function updatePassword(): void {
        $this->checkPost(); $user=Auth::user(); $new=passwordInput('new_password'); $errors=[];
        if (!password_verify(passwordInput('current_password'),$user['password'])) $errors[]='Current password is incorrect.';
        if (!validPassword($new)) $errors[]='New password must be at least 8 characters and at most 72 bytes.';
        if ($new!==passwordInput('confirm')) $errors[]='New passwords must match.';
        if ($errors) { $this->passwordForm($errors); return; }
        $model=new UserModel(); $model->updatePassword((int)$user['id'],password_hash($new,PASSWORD_DEFAULT));
        Auth::login($model->find((int)$user['id']),false);
        $this->redirect('profile','Password changed successfully. Remember-me tokens were cleared.');
    }
}
