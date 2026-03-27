<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="mb-4">FAQ</h1>
    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Comment demander une audience ?</button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Rendez-vous dans la rubrique Services puis « Demande d'audience ». Remplissez le formulaire (nom, motif, date souhaitée, téléphone/WhatsApp). Une confirmation vous sera envoyée après traitement.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Comment suivre mon dossier ?</button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Allez dans Services > Suivi de dossier. Saisissez votre référence et la catégorie du dossier pour afficher le statut et l'historique en temps réel.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Comment accéder à l'espace personnel ?</button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Les personnels du Littoral peuvent s'inscrire avec leur matricule et email. Après validation par l'administrateur, vous pourrez vous connecter et accéder au tableau de bord, aux ressources et au forum.</div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
