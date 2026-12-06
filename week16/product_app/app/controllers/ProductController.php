<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\ImageUpload;
use App\Models\ProductModel;
use App\Models\CategoryModel;
class ProductController extends Controller {
    private ProductModel $model;
    private CategoryModel $categories;
    public function __construct() { $this->model=new ProductModel(); $this->categories=new CategoryModel(); }
    public function search(): void {
        $this->checkPost();
        header('Location: '.url('products', ['search'=>input($_POST,'search'), 'category'=>max(0,(int)input($_POST,'category'))]));
        exit;
    }
    public function index(): void {
        $search=input($_GET,'search'); $category=max(0,(int)input($_GET,'category')); $size=10;
        $total=$this->model->count($search,$category); $pages=max(1,(int)ceil($total/$size));
        $page=max(1,min($pages,(int)input($_GET,'page'))); $products=$this->model->page($search,$category,$page,$size);
        $categories=$this->categories->all();
        $this->view('products/index',compact('search','category','total','pages','page','products','categories')+['title'=>'Products']);
    }
    public function show(): void { $product=$this->model->find($this->id()); if (!$product) {$this->notFound();return;} $this->view('products/show',['title'=>'Product details','product'=>$product]); }
    public function create(): void { $this->form(['name'=>'','description'=>'','price'=>'','category_id'=>'','image'=>null],[],false); }
    public function edit(): void { $d=$this->model->find($this->id()); if (!$d) {$this->notFound();return;} $this->form($d,[],true); }
    private function form(array $data,array $errors,bool $editing): void {
        $categories=$this->categories->all(); $this->view($editing?'products/edit':'products/create',compact('data','errors','editing','categories')+['title'=>$editing?'Edit product':'Add product']);
    }
    public function store(): void { $this->save(false); }
    public function update(): void { $this->save(true); }
    private function save(bool $editing): void {
        $this->checkPost(); $id=$this->id(); $old=$editing?$this->model->find($id):null;
        if ($editing && !$old) {$this->notFound();return;}
        $d=['id'=>$id,'name'=>input($_POST,'name'),'description'=>input($_POST,'description'),'price'=>input($_POST,'price'),'category_id'=>input($_POST,'category_id'),'image'=>$old['image']??null]; $errors=[];
        if ($d['name']==='' || textLength($d['name'])>200) $errors[]='Enter a product name of 1–200 characters.';
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D',$d['price']) || (float)$d['price']<=0) $errors[]='Enter a positive price with up to two decimal places.';
        if (strlen($d['description'])>60000) $errors[]='Description is too long.';
        $category=null;
        if ($d['category_id']!=='') {
            $category=filter_var($d['category_id'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if (!$category || !$this->categories->find($category)) $errors[]='Select an existing category.';
        }
        if ($errors) {$this->form($d,$errors,$editing);return;}
        try { $new=ImageUpload::store($_FILES['image']??null); } catch (\RuntimeException $e) { $this->form($d,[$e->getMessage()],$editing);return; }
        $params=[':name'=>$d['name'],':description'=>$d['description'],':price'=>$d['price'],':category_id'=>$category,':image'=>$new??$d['image']];
        try { if ($editing) $this->model->update($id,$params); else $this->model->create($params); }
        catch (\PDOException $e) { ImageUpload::remove($new); error_log($e->getMessage()); $this->form($d,['Could not save product. Check the selected category and try again.'],$editing);return; }
        if ($new && $editing) ImageUpload::remove($old['image']);
        $this->redirect('products',$editing?'Product updated successfully.':'Product created successfully.');
    }
    public function delete(): void {
        $this->checkPost(); $id=$this->id(); $old=$this->model->find($id); if (!$old) {$this->notFound();return;}
        $this->model->delete($id); ImageUpload::remove($old['image']); $this->redirect('products','Product deleted successfully.');
    }
}
