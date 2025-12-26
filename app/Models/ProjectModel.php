<?php
namespace App\Models;
use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'category', 'description', 'image', 'client_name', 'location', 'project_count', 'is_featured', 'is_active'];
    protected $useTimestamps = true;
}
