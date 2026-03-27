<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Models\AnonymousMessageModel;
use App\Models\AudienceRequestModel;
use App\Models\CommentModel;
use App\Models\DossierTrackingModel;
use App\Models\EstablishmentModel;
use App\Models\EventModel;
use App\Models\FileDepositModel;
use App\Models\ForumCategoryModel;
use App\Models\ForumPostModel;
use App\Models\ForumTopicModel;
use App\Models\IdeaModel;
use App\Models\NewsModel;
use App\Models\ProfileModel;
use App\Models\ResourceModel;
use App\Models\SettingModel;
use App\Models\TrainingEnrollmentModel;
use App\Models\TrainingModuleModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    /**
     * Seed realistic demo data across all dynamic content categories.
     */
    public function run(): void
    {
        $this->seedSettings();
        $establishmentIds = $this->seedEstablishments();
        $userIds = $this->seedUsers();
        $this->seedProfiles($userIds, $establishmentIds);
        $this->seedNews();
        $this->seedEvents();
        $resourceIds = $this->seedResources($userIds);
        $this->seedComments($resourceIds, $userIds);
        $moduleIds = $this->seedTrainingModules($userIds);
        $this->seedTrainingEnrollments($moduleIds, $userIds);
        $forumCategoryIds = $this->seedForumCategories();
        $topicIds = $this->seedForumTopicsAndPosts($forumCategoryIds, $userIds);
        $this->seedIdeas($userIds);
        $this->seedServiceForms($userIds);
        $this->seedAnonymousMessages();

        echo "Demo content seeded successfully.\n";
    }

    private function seedSettings(): void
    {
        $model = new SettingModel();
        $settings = [
            'key_figures_establishments' => '480',
            'key_figures_teachers' => '11 500',
            'key_figures_students' => '240 000',
            'audience_slot_weekdays' => 'Lundi a Jeudi, 09h00-13h00',
            'contact_whatsapp' => '+237699001122',
            'contact_email' => 'contact@dres-littoral.cm',
        ];

        foreach ($settings as $key => $value) {
            $model->setValue($key, $value);
        }
    }

    /**
     * @return array<string, int>
     */
    private function seedEstablishments(): array
    {
        $model = new EstablishmentModel();
        $items = [
            ['nom' => 'Lycee Joss de Douala', 'type' => 'general', 'departement' => 'Wouri', 'latitude' => 4.04234000, 'longitude' => 9.69415000, 'effectif' => 2850, 'contact' => '+237233420101'],
            ['nom' => 'Lycee Bilingue de Deido', 'type' => 'public', 'departement' => 'Wouri', 'latitude' => 4.06754000, 'longitude' => 9.73212000, 'effectif' => 2140, 'contact' => '+237233431010'],
            ['nom' => 'Lycee Technique de Bonaberi', 'type' => 'technique', 'departement' => 'Wouri', 'latitude' => 4.07022000, 'longitude' => 9.66250000, 'effectif' => 1630, 'contact' => '+237233444404'],
            ['nom' => 'Lycee Classique de Nkongsamba', 'type' => 'general', 'departement' => 'Moungo', 'latitude' => 4.95478000, 'longitude' => 9.94032000, 'effectif' => 1740, 'contact' => '+237233490101'],
            ['nom' => 'Lycee Classique d Edea', 'type' => 'public', 'departement' => 'Sanaga-Maritime', 'latitude' => 3.80090000, 'longitude' => 10.13110000, 'effectif' => 1395, 'contact' => '+237233460303'],
            ['nom' => 'CES de Yabassi', 'type' => 'public', 'departement' => 'Nkam', 'latitude' => 4.45692000, 'longitude' => 9.97058000, 'effectif' => 780, 'contact' => '+237233550909'],
        ];

        $ids = [];
        foreach ($items as $item) {
            $existing = $model->where('nom', $item['nom'])->first();
            if ($existing) {
                $ids[$item['nom']] = (int) $existing['id'];
                continue;
            }
            $model->insert($item);
            $ids[$item['nom']] = (int) $model->getInsertID();
        }
        return $ids;
    }

    /**
     * @return array<string, int>
     */
    private function seedUsers(): array
    {
        $model = new UserModel();
        $items = [
            [
                'key' => 'admin',
                'matricule' => 'ADMIN001',
                'email' => 'admin@dres-littoral.cm',
                'role' => 'admin',
                'password' => 'Admin2026!',
            ],
            [
                'key' => 'inspecteur_math',
                'matricule' => 'INSP-MATH-001',
                'email' => 'inspecteur.maths@dres-littoral.cm',
                'role' => 'inspecteur',
                'password' => 'Inspecteur2026!',
            ],
            [
                'key' => 'inspecteur_fr',
                'matricule' => 'INSP-FR-001',
                'email' => 'inspecteur.fr@dres-littoral.cm',
                'role' => 'inspecteur',
                'password' => 'Inspecteur2026!',
            ],
            [
                'key' => 'service_personnel',
                'matricule' => 'SP-001',
                'email' => 'service.personnel@dres-littoral.cm',
                'role' => 'service_personnel',
                'password' => 'Service2026!',
            ],
            [
                'key' => 'enseignant',
                'matricule' => 'ENS-001',
                'email' => 'enseignant.demo@dres-littoral.cm',
                'role' => 'personnel',
                'password' => 'Personnel2026!',
            ],
            [
                'key' => 'visiteur',
                'matricule' => 'VIS-001',
                'email' => 'visiteur.demo@dres-littoral.cm',
                'role' => 'visiteur',
                'password' => 'Visiteur2026!',
            ],
        ];

        $ids = [];
        foreach ($items as $item) {
            $existing = $model->where('email', $item['email'])->first();
            if ($existing) {
                $ids[$item['key']] = (int) $existing['id'];
                continue;
            }
            $model->insert([
                'matricule' => $item['matricule'],
                'email' => $item['email'],
                'password' => password_hash($item['password'], PASSWORD_ARGON2ID),
                'role' => $item['role'],
                'is_active' => 1,
            ]);
            $ids[$item['key']] = (int) $model->getInsertID();
        }

        return $ids;
    }

    /**
     * @param array<string, int> $userIds
     * @param array<string, int> $establishmentIds
     */
    private function seedProfiles(array $userIds, array $establishmentIds): void
    {
        $model = new ProfileModel();
        $items = [
            [
                'user_key' => 'admin',
                'nom' => 'EBOA',
                'prenom' => 'Administrateur',
                'telephone' => '+237690000001',
                'etablissement_id' => $establishmentIds['Lycee Joss de Douala'] ?? null,
                'grade' => 'Admin DRES',
                'disciplines' => json_encode(['Pilotage', 'Gouvernance'], JSON_UNESCAPED_UNICODE),
                'departement' => 'Wouri',
            ],
            [
                'user_key' => 'inspecteur_math',
                'nom' => 'NJOCK',
                'prenom' => 'Armand',
                'telephone' => '+237690000002',
                'etablissement_id' => $establishmentIds['Lycee Bilingue de Deido'] ?? null,
                'grade' => 'Inspecteur pedagogique',
                'disciplines' => json_encode(['Mathematiques'], JSON_UNESCAPED_UNICODE),
                'departement' => 'Wouri',
            ],
            [
                'user_key' => 'inspecteur_fr',
                'nom' => 'MBOU',
                'prenom' => 'Nadine',
                'telephone' => '+237690000003',
                'etablissement_id' => $establishmentIds['Lycee Classique de Nkongsamba'] ?? null,
                'grade' => 'Inspecteur pedagogique',
                'disciplines' => json_encode(['Francais', 'Litterature'], JSON_UNESCAPED_UNICODE),
                'departement' => 'Moungo',
            ],
            [
                'user_key' => 'service_personnel',
                'nom' => 'MBARGA',
                'prenom' => 'Lucienne',
                'telephone' => '+237690000004',
                'etablissement_id' => $establishmentIds['Lycee Classique d Edea'] ?? null,
                'grade' => 'Chef service personnel',
                'disciplines' => null,
                'departement' => 'Sanaga-Maritime',
            ],
            [
                'user_key' => 'enseignant',
                'nom' => 'KAMDEM',
                'prenom' => 'Steve',
                'telephone' => '+237690000005',
                'etablissement_id' => $establishmentIds['Lycee Technique de Bonaberi'] ?? null,
                'grade' => 'Professeur de lycee',
                'disciplines' => json_encode(['Sciences de la vie et de la terre'], JSON_UNESCAPED_UNICODE),
                'departement' => 'Wouri',
            ],
        ];

        foreach ($items as $item) {
            $userId = $userIds[$item['user_key']] ?? null;
            if (! $userId) {
                continue;
            }
            $exists = $model->where('user_id', $userId)->first();
            if ($exists) {
                continue;
            }
            $model->insert([
                'user_id' => $userId,
                'nom' => $item['nom'],
                'prenom' => $item['prenom'],
                'telephone' => $item['telephone'],
                'etablissement_id' => $item['etablissement_id'],
                'grade' => $item['grade'],
                'disciplines' => $item['disciplines'],
                'departement' => $item['departement'],
            ]);
        }
    }

    private function seedNews(): void
    {
        $model = new NewsModel();
        $items = [
            [
                'title' => 'Lancement regional de la rentree pedagogique 2026',
                'slug' => 'lancement-rentree-pedagogique-2026',
                'content' => 'La DRES Littoral a reuni les chefs d etablissements pour harmoniser les priorites pedagogiques, le suivi des performances et les actions de remediations.',
                'image' => '/assets/images/hero_littoral.png',
                'published_at' => '2026-02-20 09:00:00',
            ],
            [
                'title' => 'Formation des inspecteurs sur l evaluation par competences',
                'slug' => 'formation-inspecteurs-evaluation-competences',
                'content' => 'Un atelier regional a permis de renforcer les pratiques d accompagnement des enseignants autour des grilles de competences et du feedback constructif.',
                'image' => '/assets/images/hero_littoral.png',
                'published_at' => '2026-02-27 11:30:00',
            ],
            [
                'title' => 'Digitalisation du suivi des dossiers administratifs',
                'slug' => 'digitalisation-suivi-dossiers-administratifs',
                'content' => 'Le portail de suivi des dossiers est operationnel pour plus de transparence et une meilleure information des usagers sur l etat d avancement.',
                'image' => '/assets/images/hero_littoral.png',
                'published_at' => '2026-03-03 14:10:00',
            ],
        ];

        foreach ($items as $item) {
            if ($model->where('slug', $item['slug'])->first()) {
                continue;
            }
            $model->insert($item);
        }
    }

    private function seedEvents(): void
    {
        $model = new EventModel();
        $items = [
            [
                'title' => 'Conference regionale sur la reussite scolaire',
                'description' => 'Session de partage des bonnes pratiques entre inspecteurs, proviseurs et enseignants.',
                'date_debut' => '2026-03-18',
                'date_fin' => '2026-03-18',
                'location' => 'Delegation regionale, Douala',
            ],
            [
                'title' => 'Atelier STEM pour enseignants de sciences',
                'description' => 'Renforcement des approches experimentales et usages pedagogiques du numerique.',
                'date_debut' => '2026-03-24',
                'date_fin' => '2026-03-25',
                'location' => 'Lycee Technique de Bonaberi',
            ],
            [
                'title' => 'Journee portes ouvertes des services usagers',
                'description' => 'Presentation des services d audience, suivi de dossier et depot numerique.',
                'date_debut' => '2026-04-05',
                'date_fin' => '2026-04-05',
                'location' => 'DRES Littoral, Douala',
            ],
        ];

        foreach ($items as $item) {
            $exists = $model->where('title', $item['title'])->where('date_debut', $item['date_debut'])->first();
            if ($exists) {
                continue;
            }
            $model->insert($item);
        }
    }

    /**
     * @param array<string, int> $userIds
     * @return array<string, int>
     */
    private function seedResources(array $userIds): array
    {
        $model = new ResourceModel();
        $uploads = $this->prepareSampleUploadFiles();

        $items = [
            [
                'key' => 'math_remediation',
                'type' => 'disciplinary',
                'title' => 'Fiche de remediation en mathematiques - Classe de 3e',
                'description' => 'Activites ciblees pour consolider les acquis en algebra et resolution de problemes.',
                'discipline' => 'Mathematiques',
                'niveau' => '3e',
                'files' => json_encode([$uploads['fiche_maths']], JSON_UNESCAPED_UNICODE),
                'uploaded_by' => $userIds['inspecteur_math'] ?? $userIds['admin'],
                'is_published' => 1,
                'views' => 124,
                'downloads' => 57,
            ],
            [
                'key' => 'fr_oral',
                'type' => 'disciplinary',
                'title' => 'Guide pratique - Expression orale et argumentation',
                'description' => 'Ressource pour preparer les eleves aux epreuves orales avec grilles d evaluation.',
                'discipline' => 'Francais',
                'niveau' => 'Premiere',
                'files' => json_encode([$uploads['guide_francais']], JSON_UNESCAPED_UNICODE),
                'uploaded_by' => $userIds['inspecteur_fr'] ?? $userIds['admin'],
                'is_published' => 1,
                'views' => 98,
                'downloads' => 43,
            ],
            [
                'key' => 'circulaire_affectations',
                'type' => 'administrative',
                'title' => 'Circulaire interne - Procedure d affectation 2026',
                'description' => 'Document de reference pour la gestion des affectations et mouvements du personnel.',
                'discipline' => null,
                'niveau' => null,
                'files' => json_encode([$uploads['circulaire_affectations']], JSON_UNESCAPED_UNICODE),
                'uploaded_by' => $userIds['service_personnel'] ?? $userIds['admin'],
                'is_published' => 1,
                'views' => 76,
                'downloads' => 39,
            ],
            [
                'key' => 'module_numerique',
                'type' => 'training_module',
                'title' => 'Capsule video - Integrer le numerique en classe',
                'description' => 'Exemples pratiques d integration d outils numeriques simples dans les sequences pedagogiques.',
                'discipline' => 'Transversal',
                'niveau' => 'Tous niveaux',
                'files' => json_encode([$uploads['capsule_numerique']], JSON_UNESCAPED_UNICODE),
                'uploaded_by' => $userIds['inspecteur_math'] ?? $userIds['admin'],
                'is_published' => 1,
                'views' => 65,
                'downloads' => 21,
            ],
        ];

        $ids = [];
        foreach ($items as $item) {
            $existing = $model->where('title', $item['title'])->first();
            if ($existing) {
                $ids[$item['key']] = (int) $existing['id'];
                continue;
            }
            $model->insert($item);
            $ids[$item['key']] = (int) $model->getInsertID();
        }

        return $ids;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function prepareSampleUploadFiles(): array
    {
        $uploadDir = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $samples = [
            'fiche_maths.pdf' => "DRES Littoral - Fiche de remediation en mathematiques.\nContenu exemple pour demonstration.",
            'guide_expression_orale.pdf' => "DRES Littoral - Guide expression orale.\nContenu exemple pour demonstration.",
            'circulaire_affectations_2026.pdf' => "DRES Littoral - Circulaire affectations 2026.\nContenu exemple pour demonstration.",
            'capsule_numerique.mp4' => "Placeholder media file for demo content.",
        ];

        foreach ($samples as $name => $content) {
            $path = $uploadDir . $name;
            if (! is_file($path)) {
                file_put_contents($path, $content);
            }
        }

        return [
            'fiche_maths' => ['name' => 'Fiche_Remediation_Maths_3e.pdf', 'path' => 'fiche_maths.pdf', 'size' => filesize($uploadDir . 'fiche_maths.pdf')],
            'guide_francais' => ['name' => 'Guide_Expression_Orale.pdf', 'path' => 'guide_expression_orale.pdf', 'size' => filesize($uploadDir . 'guide_expression_orale.pdf')],
            'circulaire_affectations' => ['name' => 'Circulaire_Affectations_2026.pdf', 'path' => 'circulaire_affectations_2026.pdf', 'size' => filesize($uploadDir . 'circulaire_affectations_2026.pdf')],
            'capsule_numerique' => ['name' => 'Capsule_Numerique_Classe.mp4', 'path' => 'capsule_numerique.mp4', 'size' => filesize($uploadDir . 'capsule_numerique.mp4')],
        ];
    }

    /**
     * @param array<string, int> $resourceIds
     * @param array<string, int> $userIds
     */
    private function seedComments(array $resourceIds, array $userIds): void
    {
        $model = new CommentModel();
        $resourceId = $resourceIds['math_remediation'] ?? null;
        $teacherId = $userIds['enseignant'] ?? null;
        if (! $resourceId || ! $teacherId) {
            return;
        }

        $exists = $model->where('resource_id', $resourceId)->where('user_id', $teacherId)->first();
        if ($exists) {
            return;
        }
        $model->insert([
            'resource_id' => $resourceId,
            'user_id' => $teacherId,
            'content' => 'Ressource tres utile en classe de 3e. Les exercices de remediations ont bien fonctionne.',
            'is_moderated' => 1,
        ]);
    }

    /**
     * @param array<string, int> $userIds
     * @return array<string, int>
     */
    private function seedTrainingModules(array $userIds): array
    {
        $model = new TrainingModuleModel();
        $quiz = [
            [
                'question' => 'Quel est le premier objectif d une evaluation formative ?',
                'options' => ['Sanctionner', 'Accompagner les apprentissages', 'Classer les eleves'],
                'correct_index' => 1,
            ],
            [
                'question' => 'La remediation pedagogique doit etre :',
                'options' => ['Generique', 'Ciblee selon les difficultes', 'Reservee a la fin d annee'],
                'correct_index' => 1,
            ],
            [
                'question' => 'Un feedback efficace est :',
                'options' => ['Vague', 'Constructif et actionnable', 'Uniquement chiffre'],
                'correct_index' => 1,
            ],
        ];

        $items = [
            [
                'key' => 'evaluation_competences',
                'title' => 'Evaluation par competences - fondamentaux',
                'description' => 'Module asynchrone pour renforcer la conception des evaluations alignees aux competences.',
                'objectives' => 'Concevoir une evaluation criteree, interpreter les resultats et planifier des remediations.',
                'content' => '<h3>Plan du module</h3><p>1. Principes de l evaluation formative</p><p>2. Construction de grilles criterees</p><p>3. Exploitation pedagogique des resultats</p>',
                'quiz' => json_encode($quiz, JSON_UNESCAPED_UNICODE),
                'created_by' => $userIds['inspecteur_math'] ?? $userIds['admin'],
                'duration_minutes' => 95,
            ],
            [
                'key' => 'gestion_classe',
                'title' => 'Gestion de classe et climat scolaire positif',
                'description' => 'Techniques pratiques pour etablir un cadre favorable aux apprentissages.',
                'objectives' => 'Structurer les routines de classe et prevenir les perturbations.',
                'content' => '<h3>Contenu</h3><p>Organisation de la seance, communication pedagogique et strategie d engagement des eleves.</p>',
                'quiz' => json_encode($quiz, JSON_UNESCAPED_UNICODE),
                'created_by' => $userIds['inspecteur_fr'] ?? $userIds['admin'],
                'duration_minutes' => 70,
            ],
        ];

        $ids = [];
        foreach ($items as $item) {
            $existing = $model->where('title', $item['title'])->first();
            if ($existing) {
                $ids[$item['key']] = (int) $existing['id'];
                continue;
            }
            $model->insert($item);
            $ids[$item['key']] = (int) $model->getInsertID();
        }
        return $ids;
    }

    /**
     * @param array<string, int> $moduleIds
     * @param array<string, int> $userIds
     */
    private function seedTrainingEnrollments(array $moduleIds, array $userIds): void
    {
        $model = new TrainingEnrollmentModel();
        $moduleId = $moduleIds['evaluation_competences'] ?? null;
        $userId = $userIds['enseignant'] ?? null;
        if (! $moduleId || ! $userId) {
            return;
        }
        $exists = $model->where('module_id', $moduleId)->where('user_id', $userId)->first();
        if ($exists) {
            return;
        }
        $model->insert([
            'module_id' => $moduleId,
            'user_id' => $userId,
            'progress_percentage' => 85,
            'quiz_score' => 80,
            'certificate_issued' => 1,
            'completed_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
        ]);
    }

    /**
     * @return array<string, int>
     */
    private function seedForumCategories(): array
    {
        $model = new ForumCategoryModel();
        $items = [
            ['name' => 'Pedagogique', 'slug' => 'pedagogique', 'description' => 'Echanges sur les pratiques d enseignement, les disciplines et l animation pedagogique.', 'sort_order' => 1, 'is_active' => 1],
            ['name' => 'Administratif', 'slug' => 'administratif', 'description' => 'Questions de procedures, services et circulation des informations administratives.', 'sort_order' => 2, 'is_active' => 1],
            ['name' => 'Bonnes pratiques', 'slug' => 'bonnes-pratiques', 'description' => 'Retours d experience, astuces terrain et initiatives inspirantes.', 'sort_order' => 3, 'is_active' => 1],
        ];
        $ids = [];
        foreach ($items as $item) {
            $existing = $model->where('slug', $item['slug'])->first();
            if ($existing) {
                $model->update((int) $existing['id'], [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => $item['is_active'],
                ]);
                $ids[$item['slug']] = (int) $existing['id'];
                continue;
            }
            $model->insert($item);
            $ids[$item['slug']] = (int) $model->getInsertID();
        }
        return $ids;
    }

    /**
     * @param array<string, int> $categoryIds
     * @param array<string, int> $userIds
     * @return array<string, int>
     */
    private function seedForumTopicsAndPosts(array $categoryIds, array $userIds): array
    {
        $topicModel = new ForumTopicModel();
        $postModel = new ForumPostModel();
        $authorId = $userIds['enseignant'] ?? $userIds['admin'] ?? null;
        if (! $authorId) {
            return [];
        }

        $topics = [
            [
                'key' => 'math_sequence',
                'category_id' => $categoryIds['pedagogique'] ?? null,
                'title' => 'Partage de sequence didactique - Fonctions affines',
                'author_id' => $authorId,
                'status' => 'visible',
                'is_pinned' => 1,
                'views' => 54,
                'replies' => 0,
                'last_post_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
            [
                'key' => 'service_response_time',
                'category_id' => $categoryIds['administratif'] ?? null,
                'title' => 'Delais moyens de traitement des dossiers',
                'author_id' => $authorId,
                'status' => 'visible',
                'is_pinned' => 0,
                'views' => 33,
                'replies' => 0,
                'last_post_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
        ];

        $topicIds = [];
        foreach ($topics as $topic) {
            if (! $topic['category_id']) {
                continue;
            }
            $existing = $topicModel->where('title', $topic['title'])->first();
            if ($existing) {
                $topicIds[$topic['key']] = (int) $existing['id'];
                continue;
            }
            $topicModel->insert($topic);
            $topicIds[$topic['key']] = (int) $topicModel->getInsertID();
        }

        foreach ($topicIds as $key => $topicId) {
            $existingPost = $postModel->where('topic_id', $topicId)->first();
            if ($existingPost) {
                continue;
            }
            $content = $key === 'math_sequence'
                ? 'Voici une proposition de progression sur 3 seances avec activites diagnostiques et evaluation formative.'
                : 'Je propose de publier mensuellement des statistiques de delais de traitement pour renforcer la transparence.';
            $postModel->insert([
                'topic_id' => $topicId,
                'author_id' => $authorId,
                'content' => $content,
                'status' => 'visible',
            ]);
        }

        return $topicIds;
    }

    /**
     * @param array<string, int> $userIds
     */
    private function seedIdeas(array $userIds): void
    {
        $model = new IdeaModel();
        $items = [
            [
                'title' => 'Semaine regionale de la lecture',
                'content' => 'Mettre en place une semaine annuelle de la lecture dans tous les etablissements du Littoral.',
                'user_id' => $userIds['enseignant'] ?? null,
                'is_anonymous' => 0,
                'status' => 'etudiee',
                'likes' => 14,
            ],
            [
                'title' => 'Boite a outils orientation post-bac',
                'content' => 'Developper des fiches pratiques pour orienter les eleves de Terminale selon les filieres et debouches.',
                'user_id' => null,
                'is_anonymous' => 1,
                'status' => 'nouvelle',
                'likes' => 8,
            ],
        ];

        foreach ($items as $item) {
            $exists = $model->where('title', $item['title'])->first();
            if ($exists) {
                continue;
            }
            $model->insert($item);
        }
    }

    /**
     * @param array<string, int> $userIds
     */
    private function seedServiceForms(array $userIds): void
    {
        $audienceModel = new AudienceRequestModel();
        $dossierModel = new DossierTrackingModel();
        $depositModel = new FileDepositModel();

        if (! $audienceModel->where('telephone', '+237690123456')->first()) {
            $audienceModel->insert([
                'nom' => 'MOUAFO Jean',
                'telephone' => '+237690123456',
                'whatsapp' => '+237699123456',
                'motif' => 'Demande de clarifications sur la mutation inter-departements.',
                'date_souhaitee' => '2026-03-20',
                'statut' => 'confirmee',
            ]);
        }

        if (! $dossierModel->where('reference', 'DRES-2026-000145')->first()) {
            $historique = [
                ['date' => '2026-03-01 09:15:00', 'etape' => 'Dossier recu au service courrier'],
                ['date' => '2026-03-03 11:40:00', 'etape' => 'Transmission au service du personnel'],
                ['date' => '2026-03-06 15:10:00', 'etape' => 'Analyse en cours'],
            ];
            $dossierModel->insert([
                'reference' => 'DRES-2026-000145',
                'categorie' => 'Affectation',
                'nom_demandeur' => 'KAMDEM Steve',
                'statut' => 'en_traitement',
                'etape_actuelle' => 'Validation du chef de service',
                'historique' => json_encode($historique, JSON_UNESCAPED_UNICODE),
            ]);
        }

        $userId = $userIds['enseignant'] ?? null;
        if ($userId && ! $depositModel->where('user_id', $userId)->where('service_cible', 'Service du personnel')->first()) {
            $depositModel->insert([
                'user_id' => $userId,
                'service_cible' => 'Service du personnel',
                'files' => json_encode([['name' => 'demande_attestation.pdf', 'path' => 'circulaire_affectations_2026.pdf']], JSON_UNESCAPED_UNICODE),
                'message' => 'Depot de dossier pour attestation de prise de service.',
                'statut' => 'recu',
            ]);
        }
    }

    private function seedAnonymousMessages(): void
    {
        $model = new AnonymousMessageModel();
        $exists = $model->where('content', 'Merci pour la digitalisation du suivi des dossiers.')->first();
        if ($exists) {
            return;
        }
        $model->insert([
            'content' => 'Merci pour la digitalisation du suivi des dossiers.',
        ]);
    }
}
