<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EstablishmentModel;
use App\Models\EventModel;
use App\Models\NewsModel;
use App\Models\SettingModel;
use CodeIgniter\Database\RawSql;

/**
 * Homepage controller: authorities, key figures, news, and mini map.
 */
class Home extends BaseController
{
    /**
     * Official authorities and quotes from the validated spec (section 2.1).
     *
     * @var array<int, array<string, mixed>>
     */
    private const AUTHORITIES = [
        [
            'nom'      => 'S.E. Paul BIYA',
            'titre'    => 'President de la Republique',
            'photo'    => '/assets/images/paul_biya.jpg',
            'citation' => 'L education represente la plus grande part du budget de l Etat. C est dire l importance que nous attachons a votre formation.',
        ],
        [
            'nom'      => 'S.E. Joseph DION NGUTE',
            'titre'    => 'Premier Ministre, Chef du Gouvernement',
            'photo'    => '/assets/images/dion_ngute.jpg',
            'citation' => 'J invite tous les acteurs de l education a plus d abnegation pour que nos enfants aient une excellente annee scolaire.',
        ],
        [
            'nom'      => 'Pr. Pauline Nalova LYONGA',
            'titre'    => 'Ministre des Enseignements Secondaires',
            'photo'    => '/assets/images/Nalova-Lyonga130524500.jpg',
            'citation' => 'La modernisation de l education est une realite. Nous equipons nos ecoles pour preparer nos enfants a l avenir.',
        ],
        [
            'nom'      => 'Pierre Fabien NKOT',
            'titre'    => 'Secretaire General du MINESEC',
            'photo'    => '/assets/images/imagesNkot.jpg',
            'citation' => 'La qualite de l enseignement secondaire est notre priorite absolue.',
        ],
        [
            'nom'       => 'Mme Thamar EBOA nee Ndengue Mbongo',
            'titre'     => 'Deleguee Regionale DRES Littoral',
            'photo'     => '/assets/images/imagesThamar.jpg',
            'citation'  => 'Notre objectif est de faire du Littoral la reference nationale en matiere d enseignement secondaire.',
            'highlight' => true,
        ],
    ];

    /**
     * Homepage editorial showcase slides.
     *
     * @var array<int, array<string, string>>
     */
    private const ACTIVITY_SLIDES = [
        [
            'image'        => '/assets/images/activities/visite-ministre-douala.jpg',
            'title_key'    => 'App.Home.activities_slide_1_title',
            'text_key'     => 'App.Home.activities_slide_1_text',
            'alt_key'      => 'App.Home.activities_slide_1_alt',
            'source_url'   => 'https://www.cameroon-tribune.cm/article.html/56212/fr.html/enseignements-secondaires-le-ministre-en-visite-de',
            'source_label' => 'Cameroon Tribune',
        ],
        [
            'image'        => '/assets/images/activities/prise-fonction-thamar-eboa.jpg',
            'title_key'    => 'App.Home.activities_slide_2_title',
            'text_key'     => 'App.Home.activities_slide_2_text',
            'alt_key'      => 'App.Home.activities_slide_2_alt',
            'source_url'   => 'https://www.cameroon-tribune.cm/article.html/51206/fr.html/delegation-regionale-du-minesec-thamar-eboa-aux-commandes',
            'source_label' => 'Cameroon Tribune',
        ],
        [
            'image'        => '/assets/images/activities/baccalaureat-douala.jpg',
            'title_key'    => 'App.Home.activities_slide_3_title',
            'text_key'     => 'App.Home.activities_slide_3_text',
            'alt_key'      => 'App.Home.activities_slide_3_alt',
            'source_url'   => 'https://www.cameroon-tribune.cm/article.html/70600/fr.html/baccalaureat-de-lenseignement-general-douala-dans-la-serenite',
            'source_label' => 'Cameroon Tribune',
        ],
    ];

    /**
     * Render the public homepage.
     */
    public function index()
    {
        $settingModel = new SettingModel();
        $newsModel = new NewsModel();
        $eventModel = new EventModel();
        $establishmentModel = new EstablishmentModel();

        $chiffres = [
            'establishments' => $settingModel->getValue('key_figures_establishments') ?: '480',
            'teachers'       => $settingModel->getValue('key_figures_teachers') ?: '11 500',
            'students'       => $settingModel->getValue('key_figures_students') ?: '240 000',
        ];

        $news = $newsModel
            ->where(new RawSql('published_at IS NOT NULL'))
            ->orderBy('published_at', 'DESC')
            ->limit(4)
            ->findAll();

        $events = $eventModel
            ->where('date_debut >=', date('Y-m-d'))
            ->orderBy('date_debut', 'ASC')
            ->limit(3)
            ->findAll();

        $establishments = $establishmentModel
            ->where('latitude IS NOT NULL')
            ->where('longitude IS NOT NULL')
            ->limit(6)
            ->findAll();

        return view('home', [
            'autorites'      => self::AUTHORITIES,
            'activitySlides' => self::ACTIVITY_SLIDES,
            'chiffres'       => $chiffres,
            'news'           => $news,
            'events'         => $events,
            'establishments' => $establishments,
        ]);
    }
}
