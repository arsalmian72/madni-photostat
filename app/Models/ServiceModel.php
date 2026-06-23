<?php namespace App\Models;
use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table            = 'services';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['title', 'description', 'icon'];

    // Timestamps
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation Rules
    protected $validationRules = [
        'title'       => 'required|min_length[3]|max_length[100]',
        'description' => 'permit_empty|max_length[500]',
        'icon'        => 'permit_empty|max_length[50]'
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Service title is required.',
            'min_length' => 'Title must be at least 3 characters.'
        ]
    ];

    /**
     * Optional: Helper to get services grouped by category (if needed later)
     */
    public function getActiveServices()
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }
}