<?php namespace App\Models;
use CodeIgniter\Model;
class SettingModel extends Model {
    protected $table = 'site_settings';
    protected $allowedFields = ['shop_name', 'phone', 'address', 'email'];
}