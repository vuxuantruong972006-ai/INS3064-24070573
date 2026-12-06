<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\CategoryModel;
class CategoryController extends Controller {
    private CategoryModel $model;
    public function __construct() { $this->model=new CategoryModel(); }
    public function index(): void { $this->view('categories/index',['title'=>'Categories','categories'=>$this->model->all()]); }
    public function create(): void { $this->form(['name'=>'','description'=>''],[],false); }
    public function edit(): void { $d=$this->model->find($this->id()); if (!$d) {$this->notFound();return;} $this->form($d,[],true); }
    private function form(array $data,array $errors,bool $editing): void { $this->view($editing?'categories/edit':'categories/create',compact('data','errors','editing')+['title'=>$editing?'Edit category':'Add category']); }
    public function store(): void { $this->save(false); }
    public function update(): void { $this->save(true); }
    private function save(bool $editing): void {
        $this->checkPost(); $id=$this->id();
        if ($editing && !$this->model->find($id)) {$this->notFound();return;}
        $d=['id'=>$id,'name'=>input($_POST,'name'),'description'=>input($_POST,'description')]; $errors=[];
        if ($d['name']==='' || textLength($d['name'])>100) $errors[]='Enter a category name of 1–100 characters.';
        if (strlen($d['description'])>60000) $errors[]='Description is too long.';
        if ($errors) {$this->form($d,$errors,$editing);return;}
        $params=[':name'=>$d['name'],':description'=>$d['description']];
        if ($editing) $this->model->update($id,$params); else $this->model->create($params);
        $this->redirect('categories',$editing?'Category updated successfully.':'Category created successfully.');
    }
    public function delete(): void {
        $this->checkPost(); $id=$this->id(); if (!$this->model->find($id)) {$this->notFound();return;}
        // Foreign key SET NULL preserves products when a category is deleted.
        $this->model->delete($id); $this->redirect('categories','Category deleted. Its products are now uncategorized.');
    }
}
