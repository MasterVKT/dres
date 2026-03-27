<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class AnonymousMessageModel extends Model
{
    protected $table         = 'anonymous_messages';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['content'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat    = 'datetime';
}
