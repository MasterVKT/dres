<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProfileCareerHistoryModel extends Model
{
    protected $table         = 'profile_career_history';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'profile_id',
        'grade',
        'fonction',
        'structure',
        'date_prise_service',
        'numero_acte',
    ];
}
