<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\ImageUpload;
use App\Models\ProductModel;
use App\Models\CategoryModel;

// JSON endpoints for the authenticated product dashboard.
final class ApiController {
    private ProductModel $products;
    private CategoryModel $categories;
    public function __construct() {
        if (!Auth::check()) jsonResponse(false,null,'Please sign in again.',401);
        $this->products = new ProductModel();
        $this->categories = new CategoryModel();
    }
    public function index(): void {
        $search = input($_GET,'search');
        $category = max(0,(int)input($_GET,'category_id'));
        $total = $this->products->count($search,$category);
        $pages = max(1,(int)ceil($total/10));
        $page = max(1,min($pages,(int)input($_GET,'page')));
        $products = $this->products->page($search,$category,$page,10);
        jsonResponse(true,compact('products','total','pages','page'),'Products loaded.');
    }
    public function categories(): void {
        jsonResponse(true,$this->categories->all(),'Categories loaded.');
    }
    public function store(): void {
        Csrf::validate();
        $name=input($_POST,'name'); $description=input($_POST,'description');
        $price=input($_POST,'price'); $categoryText=input($_POST,'category_id');
        $category=null; $errors=[];
        if ($name==='' || textLength($name)>200) $errors['name']='Enter a product name of 1–200 characters.';
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D',$price) || (float)$price<=0) $errors['price']='Enter a positive price with up to two decimal places.';
        if (strlen($description)>60000) $errors['description']='Description is too long.';
        if ($categoryText!=='') {
            $category=filter_var($categoryText,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if (!$category || !$this->categories->find($category)) $errors['category_id']='Select an existing category.';
        }
        if ($errors) jsonResponse(false,null,'Validation failed.',400,$errors);
        try { $image=ImageUpload::store($_FILES['image']??null); }
        catch (\RuntimeException $e) { jsonResponse(false,null,'Validation failed.',400,['image'=>$e->getMessage()]); }
        try {
            $id=$this->products->create([':name'=>$name,':description'=>$description,':price'=>$price,':category_id'=>$category,':image'=>$image]);
        } catch (\Throwable $e) { ImageUpload::remove($image); throw $e; }
        jsonResponse(true,$this->products->find($id),'Product created successfully.',201);
    }
    public function delete(): void {
        Csrf::validate();
        $id=filter_var(input($_GET,'id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        $old=$id?$this->products->find($id):false;
        if (!$old) jsonResponse(false,null,'Product not found.',404);
        $this->products->delete($id);
        ImageUpload::remove($old['image']);
        jsonResponse(true,['id'=>$id],'Product deleted successfully.');
    }
}
