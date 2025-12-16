<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image as InterventionImage;

class StorageService {

    public function storeFile($file, string $directory, string $disk= 'public'): array {
        if(!$file) {
            return null;
        }

        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;

        $path = $file->storeAs($directory, $filename, $disk);

        $thumbnailPath = null;
        if($this->isImage($file)) {
            $thumbnailPath = $this->createThumbnail($file, $directory, $filename, $disk);
        }

        return [
            'path' => $path,
            'thumbnail_path' => $thumbnailPath,
            'original_name' => $originalName,
            'filename' => $filename,
            'extension' => $extension,
            'mime_type'  => $file->getMimeType(),
            'size'  => $file->getSize(),
            'disk'  => $disk,
        ];
    }

    public function duplicateFile(string $originalPath, string $directory, string $disk = 'public'): ?string {
        if (!Storage::disk($disk)->exists($originalPath)) {
            return null;
        }

        $originalName = basename($originalPath);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $filename = time() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '_copy.' . $extension;
        
        // Chemin complet pour la copie
        $newPath = $directory . '/' . $filename;
        
        // Copier le fichier
        $content = Storage::disk($disk)->get($originalPath);
        Storage::disk($disk)->put($newPath, $content);
        
        return $newPath;
    }

    public function deleteFile(string $path, string $disk = 'public'): bool {
        if(!Storage::disk($disk)->exists($path)) {
            return false;
        }

        if($this->isImagePath($path)) {
            $thumbnailPath = $this->getThumbnailPath($path);
            if($thumbnailPath && Storage::disk($disk)->exists($thumbnailPath)) {
                Storage::disk($disk)->delete($thumbnailPath);
            }
        }

        return Storage::disk($disk)->delete($path);
    }

    public function downloadFile(string $path, ?string $filename = null, string $disk = 'public') {
        if(!Storage::disk($disk)->exists($path)) {
            return null;
        }

        $filename = $filename ?? basename($path);

        return Storage::disk($disk)->download($path, $filename);
    }

    public function getUrl(string $path, string $disk = 'public'): ?string {
        if (!Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }

    public function getThumbnailUrl(string $imagePath, string $disk = 'public'): ?string {
        if (!$this->isImagePath($imagePath)) {
            return null;
        }

        $thumbnailPath = $this->getThumbnailPath($imagePath);

         if ($thumbnailPath && Storage::disk($disk)->exists($thumbnailPath)) {
            return Storage::disk($disk)->url($thumbnailPath);
        }

        // Si pas de miniature, retourner l'image originale
        return $this->getUrl($imagePath, $disk);
    }

    private function isImage($file): bool {
        $mimeType = $file->getMimeType();
        return sttrpos($mimeType, 'image/') === 0;
    }

    private function isImagePath(string $path): bool {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];

        return in_array($extension, $imageExtensions);
    }

    private function createThumbnail($file, string $directory, string $filename, string $disk = 'public'): ?string
    {
        try {
            $thumbnailName = 'thumb_' . $filename;
            $thumbnailPath = $directory . '/' . $thumbnailName;
            
            // Créer la miniature avec Intervention Image
            $image = InterventionImage::make($file->getRealPath());
            $image->resize(300, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            
            // Sauvegarder la miniature
            $image->save(storage_path('app/public/' . $thumbnailPath));
            
            return $thumbnailPath;
            
        } catch (\Exception $e) {
            logger()->error('Erreur création miniature', [
                'file' => $filename,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    public function storeMultipleFiles(array $files, string $directory, string $disk = 'public'): array
    {
        $storedFiles = [];
        
        foreach ($files as $file) {
            $storedFiles[] = $this->storeFile($file, $directory, $disk);
        }
        
        return array_filter($storedFiles);
    }

    public function moveFile(string $fromPath, string $toDirectory, string $disk = 'public'): ?string
    {
        if (!Storage::disk($disk)->exists($fromPath)) {
            return null;
        }

        $filename = basename($fromPath);
        $toPath = $toDirectory . '/' . $filename;
        
        // Déplacer le fichier
        Storage::disk($disk)->move($fromPath, $toPath);
        
        // Si c'est une image, déplacer aussi la miniature
        if ($this->isImagePath($fromPath)) {
            $thumbnailFromPath = $this->getThumbnailPath($fromPath);
            if ($thumbnailFromPath && Storage::disk($disk)->exists($thumbnailFromPath)) {
                $thumbnailToPath = $this->getThumbnailPath($toPath);
                Storage::disk($disk)->move($thumbnailFromPath, $thumbnailToPath);
            }
        }
        
        return $toPath;
    }

    /**
     * Copier un fichier
     */
    public function copyFile(string $fromPath, string $toDirectory, string $disk = 'public'): ?string
    {
        if (!Storage::disk($disk)->exists($fromPath)) {
            return null;
        }

        $filename = basename($fromPath);
        $toPath = $toDirectory . '/' . $filename;
        
        // Copier le fichier
        Storage::disk($disk)->copy($fromPath, $toPath);
        
        // Si c'est une image, copier aussi la miniature
        if ($this->isImagePath($fromPath)) {
            $thumbnailFromPath = $this->getThumbnailPath($fromPath);
            if ($thumbnailFromPath && Storage::disk($disk)->exists($thumbnailFromPath)) {
                $thumbnailToPath = $this->getThumbnailPath($toPath);
                Storage::disk($disk)->copy($thumbnailFromPath, $thumbnailToPath);
            }
        }
        
        return $toPath;
    }

    /**
     * Vérifier la taille d'un fichier
     */
    public function getFileSize(string $path, string $disk = 'public'): int
    {
        if (!Storage::disk($disk)->exists($path)) {
            return 0;
        }

        return Storage::disk($disk)->size($path);
    }

    /**
     * Obtenir le type MIME d'un fichier
     */
    public function getMimeType(string $path, string $disk = 'public'): ?string
    {
        if (!Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->mimeType($path);
    }

    /**
     * Obtenir la date de dernière modification
     */
    public function getLastModified(string $path, string $disk = 'public'): ?\Carbon\Carbon
    {
        if (!Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->lastModified($path);
    }

    /**
     * Vérifier si un répertoire existe
     */
    public function directoryExists(string $directory, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->exists($directory);
    }

    /**
     * Créer un répertoire
     */
    public function createDirectory(string $directory, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->makeDirectory($directory);
    }

    /**
     * Supprimer un répertoire et son contenu
     */
    public function deleteDirectory(string $directory, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->deleteDirectory($directory);
    }

    /**
     * Lister les fichiers d'un répertoire
     */
    public function listFiles(string $directory, string $disk = 'public'): array
    {
        if (!Storage::disk($disk)->exists($directory)) {
            return [];
        }

        return Storage::disk($disk)->files($directory);
    }

    /**
     * Lister les répertoires d'un répertoire
     */
    public function listDirectories(string $directory, string $disk = 'public'): array
    {
        if (!Storage::disk($disk)->exists($directory)) {
            return [];
        }

        return Storage::disk($disk)->directories($directory);
    }

    /**
     * Nettoyer les fichiers temporaires
     */
    public function cleanupTemporaryFiles(int $hours = 24, string $directory = 'temp', string $disk = 'public'): array
    {
        $deletedFiles = [];
        $files = $this->listFiles($directory, $disk);
        
        foreach ($files as $file) {
            $lastModified = $this->getLastModified($file, $disk);
            
            if ($lastModified && $lastModified->diffInHours(now()) > $hours) {
                if ($this->deleteFile($file, $disk)) {
                    $deletedFiles[] = $file;
                }
            }
        }
        
        return $deletedFiles;
    }

    /**
 * Mettre à jour les images
 */
private function updateImages(Enquete $enquete, Request $request): array
{
    $validated = $request->validated();
    
    // Supprimer les images sélectionnées
    $deletedCount = 0;
    if (isset($validated['supprimer_images'])) {
        foreach ($validated['supprimer_images'] as $imageId) {
            $image = Image::find($imageId);
            if ($image && $image->enquete_id == $enquete->id) {
                // Utiliser StorageService pour supprimer
                $this->storageService->deleteFile($image->nom_fichier, 'public');
                $image->delete();
                $deletedCount++;
            }
        }
    }
    
    // Ajouter de nouvelles images
    $imagesCount = 0;
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            // Utiliser StorageService pour stocker
            $fileInfo = $this->storageService->storeFile($file, 'enquetes/images', 'public');
            
            if ($fileInfo) {
                Image::create([
                    'enquete_id' => $enquete->id,
                    'nom_fichier' => $fileInfo['path'],
                    'nom_original' => $fileInfo['original_name'],
                    'type_fichier' => $fileInfo['mime_type'],
                    'taille' => $fileInfo['size'],
                    'date_upload' => now(),
                    'categorie' => $validated['categorie'],
                    'description' => $validated['description'] ?? null,
                    'thumbnail_path' => $fileInfo['thumbnail_path'] ?? null,
                ]);
                
                $imagesCount++;
            }
        }
    }
    
    return [
        'modifications' => [
            'action' => 'Mise à jour des images',
            'details' => 'Ajout/suppression d\'images',
            'categorie' => $validated['categorie'],
            'nombre_ajoutees' => $imagesCount,
            'nombre_supprimees' => $deletedCount,
            'section' => 'images',
        ],
        'images_count' => $imagesCount,
    ];
}
}