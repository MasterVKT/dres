<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProfileChildModel extends Model
{
    protected $table         = 'profile_children';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'profile_id',
        'nom_complet',
        'date_naissance',
        'lieu_naissance',
        'autre_parent',
        'prestations',
    ];
}
