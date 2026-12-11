<?php
// Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
namespace App\Controllers;
use App\Models\ContactModel;
use PDOException;
class ContactController {
    private ContactModel $model;
    public function __construct() { $this->model = new ContactModel(); }
    private function view(string $template, string $title, array $data=[]): void {
        extract($data, EXTR_SKIP);
        $view = dirname(__DIR__) . '/views/contacts/' . $template . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }
    private function id(): int { return (int)filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); }
    private function notFound(): void {
        http_response_code(404);
        $this->view('not_found','Contact not found');
    }
    private function data(): array {
        $data=[];
        foreach (['name','email','phone','group_name','notes'] as $key) $data[$key]=textValue($_POST,$key);
        return $data;
    }
    private function validate(array $data, int $id=0): array {
        $errors=[];
        if ($data['name']==='' || mb_strlen($data['name'])>100) $errors['name']='Enter a name of 1-100 characters.';
        if (!filter_var($data['email'],FILTER_VALIDATE_EMAIL) || strlen($data['email'])>150) $errors['email']='Enter a valid email address.';
        elseif ($this->model->emailExists($data['email'],$id)) $errors['email']='This email is already in use.';
        if (strlen($data['phone'])>20 || ($data['phone']!=='' && !preg_match('/^[0-9+(). -]+$/D',$data['phone']))) $errors['phone']='Enter a valid phone number.';
        if (!in_array($data['group_name'],GROUPS,true)) $errors['group_name']='Choose a valid group.';
        if (strlen($data['notes'])>60000) $errors['notes']='Notes are too long.';
        return $errors;
    }
    public function index(): void {
        $search=textValue($_GET,'search'); $sort=textValue($_GET,'sort');
        if (!in_array($sort,['name','email','phone','group','created'],true)) $sort='name';
        $dir=textValue($_GET,'dir')==='desc'?'DESC':'ASC';
        $contacts=$this->model->all($search,$sort,$dir); $total=$this->model->count();
        $this->view('index','Your contacts',compact('contacts','total','search','sort','dir'));
    }
    public function create(): void {
        $data=['name'=>'','email'=>'','phone'=>'','group_name'=>'General','notes'=>'']; $errors=[];
        $this->view('create','Add new contact',['contactData'=>$data,'errors'=>$errors]);
    }
    public function store(): void {
        checkCsrf(); $data=$this->data(); $errors=$this->validate($data);
        if (!$errors) {
            try { $this->model->create($data); flash('Contact added successfully!'); redirectHome(); }
            catch (PDOException $e) { if ($e->getCode()==='23000') $errors['email']='This email is already in use.'; else $errors['general']='Unable to save contact.'; }
        }
        $this->view('create','Add new contact',['contactData'=>$data,'errors'=>$errors]);
    }
    public function edit(): void {
        $id=$this->id(); $contact=$this->model->find($id);
        if (!$contact) { $this->notFound(); return; }
        $this->view('edit','Edit contact',['contactData'=>$contact,'errors'=>[],'id'=>$id]);
    }
    public function update(): void {
        checkCsrf(); $id=$this->id();
        if (!$this->model->find($id)) { $this->notFound(); return; }
        $data=$this->data(); $errors=$this->validate($data,$id);
        if (!$errors) {
            try { $this->model->update($id,$data); flash('Contact updated successfully!'); redirectHome(); }
            catch (PDOException $e) { if ($e->getCode()==='23000') $errors['email']='This email is already in use.'; else $errors['general']='Unable to update contact.'; }
        }
        $this->view('edit','Edit contact',['contactData'=>$data,'errors'=>$errors,'id'=>$id]);
    }
    public function delete(): void {
        $id=$this->id(); $contact=$this->model->find($id);
        if (!$contact) { $this->notFound(); return; }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            checkCsrf();
            try { if ($this->model->delete($id)) flash('Contact deleted successfully!'); else flash('Contact was already removed.','warning'); }
            catch (PDOException $e) { flash('Unable to delete contact.','error'); }
            redirectHome();
        }
        $this->view('delete','Delete contact',compact('contact','id'));
    }
}
