<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * Static and content pages: about, FAQ, contact, message delegue.
 */
class Pages extends BaseController
{
    public function about()
    {
        return view('pages/about');
    }

    public function faq()
    {
        return view('pages/faq');
    }

}
