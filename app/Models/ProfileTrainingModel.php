<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProfileTrainingModel extends Model
{
    protected $table         = 'profile_trainings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'profile_id',
        'intitule',
        'institution',
        'pays',
        'date_debut',
        'date_fin',
        'benefices_competences',
    ];
}
