<?php
namespace App\Core;
final class ImageUpload {
    // Only allow actual image files with matching MIME and extension.
    public static function store(?array $file): ?string {
        if ($file===null || ($file['error']??null)===UPLOAD_ERR_NO_FILE) return null;
        if (($file['error']??null)!==UPLOAD_ERR_OK || !is_string($file['tmp_name']??null)) throw new \RuntimeException('Upload failed. Choose an image under 2 MB.');
        $tmp=$file['tmp_name'];
        if (!is_uploaded_file($tmp) || filesize($tmp)>2*1024*1024 || filesize($tmp)===0) throw new \RuntimeException('Image must be smaller than or equal to 2 MB.');
        $ext=strtolower(pathinfo((string)$file['name'],PATHINFO_EXTENSION));
        $allowed=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif'];
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $info=@getimagesize($tmp);
        if (!isset($allowed[$ext]) || $mime!==$allowed[$ext] || !$info || $info['mime']!==$mime) throw new \RuntimeException('Only valid JPEG, PNG or GIF images are allowed.');
        $name=bin2hex(random_bytes(16)).'.'.$ext;
        $dir=dirname(__DIR__,2).'/public/uploads/';
        if (!move_uploaded_file($tmp,$dir.$name)) throw new \RuntimeException('Could not save image. Check uploads folder permissions.');
        return $name;
    }
    public static function remove(?string $name): void {
        if ($name && preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|gif)$/D',$name)) {
            $path=dirname(__DIR__,2).'/public/uploads/'.$name;
            if (is_file($path)) @unlink($path);
        }
    }
}
