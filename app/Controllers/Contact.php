<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AnonymousMessageModel;

/**
 * Contact form and anonymous message to Delegate.
 */
class Contact extends BaseController
{
    public function index()
    {
        return view('pages/contact');
    }

    /**
     * Submit contact form (generic).
     */
    public function submit()
    {
        $rules = ['nom' => 'required', 'email' => 'required|valid_email', 'message' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        return redirect()->back()->with('success', 'Votre message a bien été envoyé.');
    }

    /**
     * Anonymous message to the Delegate (stored in DB).
     */
    public function messageDelegue()
    {
        $rules = ['content' => 'required|min_length[10]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Le message doit contenir au moins 10 caractères.');
        }
        $model = new AnonymousMessageModel();
        $model->insert(['content' => $this->request->getPost('content')]);
        return redirect()->back()->with('success', 'Votre message anonyme a été transmis au Délégué.');
    }
}
