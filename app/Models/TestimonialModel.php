<?php
namespace App\Models;
use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table = 'testimonials';
    protected $primaryKey = 'id';
    protected $allowedFields = ['client_name', 'profession', 'testimonial', 'photo', 'rating', 'is_active', 'order_num'];
    protected $useTimestamps = true;
}
