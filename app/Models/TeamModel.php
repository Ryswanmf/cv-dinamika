<?php
namespace App\Models;
use CodeIgniter\Model;

class TeamModel extends Model
{
    protected $table = 'team';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'position', 'bio', 'photo', 'facebook', 'twitter', 'instagram', 'linkedin', 'order_num', 'is_active'];
    protected $useTimestamps = true;
}
