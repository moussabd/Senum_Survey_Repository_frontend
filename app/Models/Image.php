<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'enquete_id',
        'nom_fichier',
        'nom_original',
        'type_fichier',
        'taille',
        'date_upload',
        'categorie',
        'description',
        'thumbnail_path',
    ];

    protected $casts = [
        'date_upload' => 'datetime',
        'taille' => 'integer',
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }

    // Accessors
    public function getUrlAttribute()
    {
        return Storage::disk('public')->url($this->nom_fichier);
    }

    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_path) {
            return Storage::disk('public')->url($this->thumbnail_path);
        }
        return $this->url;
    }

    public function getSizeFormattedAttribute()
    {
        $bytes = $this->taille;
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }

        return $bytes;
    }

    public function getIsImageAttribute()
    {
        return strpos($this->type_fichier, 'image/') === 0;
    }
}