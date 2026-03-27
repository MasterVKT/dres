<?php
namespace Config;
use CodeIgniter\Router\RouteCollection;
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');
$routes->get('files/photo/(:segment)', 'Files::photo/$1');
$routes->get('about', 'Pages::about');
$routes->get('news', 'News::index');
$routes->get('news/(:segment)', 'News::show/$1');
$routes->get('events', 'Events::index');
$routes->get('faq', 'Pages::faq');
$routes->get('contact', 'Contact::index');
$routes->post('contact', 'Contact::submit');
$routes->post('message-delegue', 'Contact::messageDelegue');
$routes->get('map', 'Map::index');
$routes->get('map/data', 'Map::data');
$routes->get('resources', 'Resources::index');
$routes->get('resources/pedagogiques', 'Resources::pedagogiques');
$routes->get('resources/administratives', 'Resources::administratives');
$routes->get('resources/detail/(:num)', 'Resources::detail/$1');
$routes->get('resources/download/(:num)/(:num)', 'Resources::download/$1/$2');
$routes->get('services/request-audience', 'Services::audience');
$routes->post('services/request-audience', 'Services::saveAudience');
$routes->get('services/track-file', 'Services::trackFileForm');
$routes->post('services/track-file', 'Services::trackFile');
$routes->group('dashboard', ['filter' => ['role:personnel,inspecteur,service_personnel,admin', 'profile_complete']], function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('profile', 'Profile::index');
    $routes->post('profile', 'Profile::update');
    $routes->get('resources/my', 'Resources::my');
    $routes->get('forum', 'Forum::index');
    $routes->get('forum/category/(:num)', 'Forum::category/$1');
    $routes->get('forum/topic/(:num)', 'Forum::topic/$1');
    $routes->post('forum/topic/(:num)', 'Forum::topic/$1');
    $routes->get('forum/new', 'Forum::newTopic');
    $routes->post('forum/create', 'Forum::createTopic');
    $routes->get('ideas', 'Ideas::index');
    $routes->post('ideas', 'Ideas::submit');
    $routes->post('ideas/like/(:num)', 'Ideas::like/$1');
    $routes->get('file-deposit', 'Services::fileDepositForm');
    $routes->post('file-deposit', 'Services::saveFileDeposit');
    $routes->get('training', 'Training::index');
    $routes->get('training/show/(:num)', 'Training::show/$1');
    $routes->get('training/start/(:num)', 'Training::start/$1');
    $routes->get('training/progress/(:num)', 'Training::progress/$1');
    $routes->post('training/progress/(:num)', 'Training::progress/$1');
    $routes->get('training/quiz/(:num)', 'Training::quiz/$1');
    $routes->post('training/quiz/(:num)', 'Training::submitQuiz/$1');
    $routes->get('training/certificate/(:num)', 'Training::certificate/$1');
    $routes->get('stats/personal', 'Stats::personal');

    $routes->group('inspecteur', ['filter' => 'role:inspecteur,admin'], function ($routes) {
        $routes->post('resources/upload', 'Dashboard::uploadInspectorResource');
        $routes->post('comments/moderate/(:num)', 'Dashboard::moderateInspectorComment/$1');
        $routes->post('training/create', 'Dashboard::createInspectorModule');
    });

    $routes->group('service-personnel', ['filter' => 'role:service_personnel,admin'], function ($routes) {
        $routes->post('resources/upload', 'Dashboard::uploadPersonnelResource');
    });
});

$routes->group('training', ['filter' => ['role:personnel,inspecteur,service_personnel,admin', 'profile_complete']], function ($routes) {
    $routes->get('/', 'Training::index');
    $routes->get('view/(:num)', 'Training::show/$1');
    $routes->get('show/(:num)', 'Training::show/$1');
    $routes->get('start/(:num)', 'Training::start/$1');
    $routes->get('progress/(:num)', 'Training::progress/$1');
    $routes->post('progress/(:num)', 'Training::progress/$1');
    $routes->get('quiz/(:num)', 'Training::quiz/$1');
    $routes->post('quiz/(:num)', 'Training::submitQuiz/$1');
    $routes->get('certificate/(:num)', 'Training::certificate/$1');
});

$routes->group('admin', ['filter' => ['role:admin,service_personnel', 'profile_complete']], function($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('forum', 'Admin\Forum::index');
    $routes->match(['get', 'post'], 'forum/categories', 'Admin\Forum::categories');
    $routes->match(['get', 'post'], 'forum/categories/edit/(:num)', 'Admin\Forum::editCategory/$1');
    $routes->post('forum/categories/toggle/(:num)', 'Admin\Forum::toggleCategory/$1');
    $routes->post('forum/topics/status/(:num)', 'Admin\Forum::updateTopicStatus/$1');
    $routes->post('forum/topics/pin/(:num)', 'Admin\Forum::pinTopic/$1');
    $routes->post('forum/posts/status/(:num)', 'Admin\Forum::updatePostStatus/$1');
    $routes->get('resources', 'Admin\Resources::index');
    $routes->get('resources/upload', 'Admin\Resources::uploadForm');
    $routes->post('resources/upload', 'Admin\Resources::upload');
    $routes->get('audiences', 'Admin\Services::audiences');
    $routes->post('audiences/update/(:num)', 'Admin\Services::updateAudience/$1');
    $routes->get('dossiers', 'Admin\Services::dossiers');
    $routes->post('dossiers/update/(:num)', 'Admin\Services::updateDossier/$1');
    $routes->get('stats', 'Admin\Stats::index');
});

$routes->group('admin', ['filter' => ['role:admin', 'profile_complete']], function ($routes) {
    $routes->get('training-modules', 'Admin\Training::index');
    $routes->get('training-modules/create', 'Admin\Training::create');
    $routes->post('training-modules/create', 'Admin\Training::create');
    $routes->get('training-modules/edit/(:num)', 'Admin\Training::edit/$1');
    $routes->post('training-modules/edit/(:num)', 'Admin\Training::edit/$1');
    $routes->post('training-modules/delete/(:num)', 'Admin\Training::delete/$1');
    $routes->get('map', 'Admin\Map::index');
    $routes->post('map/add', 'Admin\Map::add');
    $routes->get('map/edit/(:num)', 'Admin\Map::edit/$1');
    $routes->post('map/edit/(:num)', 'Admin\Map::edit/$1');
    $routes->post('map/delete/(:num)', 'Admin\Map::delete/$1');
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings', 'Admin\Settings::save');
    $routes->get('news', 'Admin\News::index');
    $routes->get('news/create', 'Admin\News::edit/0');
    $routes->get('news/edit/(:num)', 'Admin\News::edit/$1');
    $routes->post('news/create', 'Admin\News::edit/0');
    $routes->post('news/edit/(:num)', 'Admin\News::edit/$1');
    $routes->post('news/delete/(:num)', 'Admin\News::delete/$1');
    $routes->get('events', 'Admin\Events::index');
    $routes->get('events/create', 'Admin\Events::edit/0');
    $routes->get('events/edit/(:num)', 'Admin\Events::edit/$1');
    $routes->post('events/create', 'Admin\Events::edit/0');
    $routes->post('events/edit/(:num)', 'Admin\Events::edit/$1');
    $routes->post('events/delete/(:num)', 'Admin\Events::delete/$1');
    $routes->get('ideas', 'Admin\Ideas::index');
    $routes->post('ideas/status/(:num)', 'Admin\Ideas::updateStatus/$1');
});
