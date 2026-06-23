<?php namespace App\Models;
use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table            = 'gallery_images';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['image_path', 'caption'];

    // Timestamps
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    // Validation Rules
    protected $validationRules = [
        'image_path' => 'required|min_length[3]|max_length[255]',
        'caption'    => 'permit_empty|max_length[100]'
    ];

    protected $validationMessages = [
        'image_path' => [
            'required' => 'Image file is required.'
        ]
    ];

    /**
     * Helper: Get latest images for homepage
     */
    public function getLatestImages(int $limit = 8)
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }

    /**
     * Helper: Delete image record & file from server
     */
    public function deleteImageWithFile(int $id): bool
    {
        $image = $this->find($id);
        if ($image) {
            $filePath = ROOTPATH . 'public/uploads/' . $image['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return $this->delete($id);
        }
        return false;
    }
}