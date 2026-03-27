<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ExtendProfilesForFullPersonnelRecords extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'profile_completion_percentage' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'default'    => 0,
                'after'      => 'photo',
            ],
            'profile_is_complete' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'profile_completion_percentage',
            ],
            'profile_review_status' => [
                'type'       => 'ENUM',
                'constraint' => ['draft', 'submitted', 'reviewed'],
                'default'    => 'draft',
                'after'      => 'profile_is_complete',
            ],
        ]);

        $this->forge->addColumn('profiles', [
            'civilite' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'user_id'],
            'sexe' => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true, 'after' => 'civilite'],
            'date_naissance' => ['type' => 'DATE', 'null' => true, 'after' => 'prenom'],
            'lieu_naissance' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'date_naissance'],
            'region_origine' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'lieu_naissance'],
            'departement_origine' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'region_origine'],
            'adresse_residence' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'telephone'],
            'langue_enseignement' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'adresse_residence'],
            'ethnie' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'langue_enseignement'],
            'numero_cni' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true, 'after' => 'ethnie'],
            'numero_nui' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true, 'after' => 'numero_cni'],
            'fonction' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'grade'],
            'structure_actuelle' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'fonction'],
            'service_actuel' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'structure_actuelle'],
            'region_service' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'service_actuel'],
            'departement_service' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'region_service'],
            'statut_matrimonial' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'departement_service'],
            'nombre_enfants' => ['type' => 'INT', 'null' => true, 'after' => 'statut_matrimonial'],
            'nombre_conjoints' => ['type' => 'INT', 'null' => true, 'after' => 'nombre_enfants'],
            'conjoint_nom' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true, 'after' => 'nombre_conjoints'],
            'conjoint_fonction' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true, 'after' => 'conjoint_nom'],
            'conjoint_minesec' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'after' => 'conjoint_fonction'],
            'employeur_conjoint' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true, 'after' => 'conjoint_minesec'],
            'arrondissement_residence_conjoint' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true, 'after' => 'employeur_conjoint'],
            'is_handicape' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'after' => 'arrondissement_residence_conjoint'],
            'has_declared_children' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'after' => 'is_handicape'],
            'categorie' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'has_declared_children'],
            'classe_echelon' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'categorie'],
            'indice' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'classe_echelon'],
            'date_integration' => ['type' => 'DATE', 'null' => true, 'after' => 'indice'],
            'specialite_recrutement' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'date_integration'],
            'ecole_formation' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'specialite_recrutement'],
            'matieres_enseignees' => ['type' => 'JSON', 'null' => true, 'after' => 'ecole_formation'],
            'date_prise_service_poste_actuel' => ['type' => 'DATE', 'null' => true, 'after' => 'matieres_enseignees'],
            'anciennete_enseignement_ans' => ['type' => 'INT', 'null' => true, 'after' => 'date_prise_service_poste_actuel'],
            'charge_horaire_hebdo' => ['type' => 'INT', 'null' => true, 'after' => 'anciennete_enseignement_ans'],
            'position_administrative' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'charge_horaire_hebdo'],
            'has_training_history' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'after' => 'position_administrative'],
        ]);

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'profile_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'nom_complet' => ['type' => 'VARCHAR', 'constraint' => 160],
            'date_naissance' => ['type' => 'DATE', 'null' => true],
            'lieu_naissance' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'autre_parent' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'prestations' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('profile_id', 'profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('profile_children');

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'profile_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'type_degree' => ['type' => 'ENUM', 'constraint' => ['recrutement', 'entree_ens', 'autre'], 'default' => 'autre'],
            'intitule' => ['type' => 'VARCHAR', 'constraint' => 255],
            'niveau' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'specialite' => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'institution' => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'annee' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('profile_id', 'profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('profile_degrees');

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'profile_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'grade' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'fonction' => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'structure' => ['type' => 'VARCHAR', 'constraint' => 255],
            'date_prise_service' => ['type' => 'DATE', 'null' => true],
            'numero_acte' => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('profile_id', 'profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('profile_career_history');

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'profile_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'intitule' => ['type' => 'VARCHAR', 'constraint' => 255],
            'institution' => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'pays' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'date_debut' => ['type' => 'DATE', 'null' => true],
            'date_fin' => ['type' => 'DATE', 'null' => true],
            'benefices_competences' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('profile_id', 'profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('profile_trainings');
    }

    public function down()
    {
        $this->forge->dropTable('profile_trainings', true);
        $this->forge->dropTable('profile_career_history', true);
        $this->forge->dropTable('profile_degrees', true);
        $this->forge->dropTable('profile_children', true);

        $this->forge->dropColumn('profiles', [
            'civilite',
            'sexe',
            'date_naissance',
            'lieu_naissance',
            'region_origine',
            'departement_origine',
            'adresse_residence',
            'langue_enseignement',
            'ethnie',
            'numero_cni',
            'numero_nui',
            'fonction',
            'structure_actuelle',
            'service_actuel',
            'region_service',
            'departement_service',
            'statut_matrimonial',
            'nombre_enfants',
            'nombre_conjoints',
            'conjoint_nom',
            'conjoint_fonction',
            'conjoint_minesec',
            'employeur_conjoint',
            'arrondissement_residence_conjoint',
            'is_handicape',
            'has_declared_children',
            'categorie',
            'classe_echelon',
            'indice',
            'date_integration',
            'specialite_recrutement',
            'ecole_formation',
            'matieres_enseignees',
            'date_prise_service_poste_actuel',
            'anciennete_enseignement_ans',
            'charge_horaire_hebdo',
            'position_administrative',
            'has_training_history',
        ]);

        $this->forge->dropColumn('users', [
            'profile_completion_percentage',
            'profile_is_complete',
            'profile_review_status',
        ]);
    }
}
