<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PhotoGallery extends Model {
    protected $fillable = ['title', 'slug', 'galleryable_type', 'galleryable_id', 'images', 'is_public'];
    protected $casts = ['images' => 'array', 'is_public' => 'boolean'];
    public function galleryable() { return $this->morphTo(); }
}