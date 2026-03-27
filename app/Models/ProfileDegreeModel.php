<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProfileDegreeModel extends Model
{
    protected $table         = 'profile_degrees';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'profile_id',
        'type_degree',
        'intitule',
        'niveau',
        'specialite',
        'institution',
        'annee',
    ];
}
