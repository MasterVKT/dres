**INTRODUCTION, OBJECTIFS, PUBLIC, ARCHITECTURE GLOBALE & STACK
TECHNIQUE**

**1.1 Objet du Cahier des Charges**

Le présent document constitue le **Cahier des Charges complet et
définitif** du site internet officiel de la **Délégation Régionale des
Enseignements Secondaires du Littoral** (DRES Littoral), Ministère des
Enseignements Secondaires (MINESEC), Cameroun.

Le site a pour vocation d'être :

-   Un outil de **communication institutionnelle** hiérarchique et
    moderne

-   Une **plateforme de services** pour les usagers et personnels

-   Un **espace de formation continue** et de ressources pédagogiques

-   Un **outil de transparence et de digitalisation** des procédures
    administratives régionales

**1.2 Contexte**

-   Région du Littoral (Douala) -- environ 480 établissements
    secondaires, \~11 500 enseignants, \~240 000 élèves (chiffres
    2025-2026).

-   Déléguée Régionale : Mme Thamar Eboa née Ndengue Mbongo.

-   Nécessité de moderniser les échanges entre la DRES, les inspecteurs,
    les chefs d'établissement, les enseignants et le public.

**1.3 Objectifs Généraux**

  --------------------------------------------------------------------------
  **Objectif**                   **Niveau de   **Indicateur de succès
                                 priorité**    attendu**
  ------------------------------ ------------- -----------------------------
  Centraliser l'information      Haute         80 % des ressources
  pédagogique et administrative                accessibles en 1 clic

  Fluidifier les démarches       Haute         Réduction de 60 % des
  administratives                              appels/visites inutiles

  Favoriser la formation         Très haute    \> 30 % des enseignants
  continue des enseignants                     utilisent la mini-plateforme
                                               la 1re année

  Renforcer la transparence et   Haute         Forum et Boîte à idées actifs
  la participation                             

  Positionner la DRES Littoral   Stratégique   Site cité en exemple par le
  comme référence digitale au                  MINESEC
  Cameroun                                     
  --------------------------------------------------------------------------

**1.4 Publics Cibles & Personas**

  -------------------------------------------------------------------------
  **Persona**     **Accès**     **Besoins principaux**
  --------------- ------------- -------------------------------------------
  Visiteur /      Public        Actualités, carte des établissements,
  Parent / Élève                demande d'audience, suivi dossier

  Enseignant /    Connecté      Profil, ressources, forum, modules de
  Personnel                     formation, dépôt fichiers, stats perso

  Inspecteur      Connecté +    Upload ressources multimédia, modération
  Pédagogique     rôle          par discipline

  Service du      Connecté +    Publications officielles, gestion
  Personnel       rôle          affectations

  Admin DRES      Back-office   Tout + statistiques régionales

  Déléguée        Dashboard     Vue d'ensemble, messages anonymes,
  Régionale       spécial       audiences
  -------------------------------------------------------------------------

**1.5 Architecture Globale du Site**

**Arborescence principale**

**Pages publiques**

-   Accueil (hiérarchie autorités + hero + chiffres clés)

-   À propos (missions, organigramme)

-   Actualités & Événements

-   Ressources pédagogiques

-   Carte interactive des établissements

-   Services aux usagers (audience, suivi dossier, contact)

-   FAQ

**Espace connecté**

-   Tableau de bord personnel

-   Mon profil

-   Ressources & modules de formation

-   Forum fermé

-   Boîte à idées

-   Dépôt de fichiers

-   Statistiques personnelles

**Back-office admin**

-   Dashboard régional

-   Gestion utilisateurs

-   Gestion ressources

-   Gestion modules de formation

-   Gestion carte

-   Gestion audiences & dossiers

-   Statistiques avancées

**1.6 Stack Technique Choisie**

  ------------------------------------------------------------------------
  **Couche**          **Technologie**            **Version recommandée**
  ------------------- -------------------------- -------------------------
  Backend             CodeIgniter 4              4.5+ (MVC)

  Frontend            Bootstrap 5 + Alpine.js    5.3.3

  Base de données     MySQL                      8

  Carte               Leaflet.js                 1.9.4

  Graphiques          Chart.js                   4.4

  Calendrier          FullCalendar               6

  Éditeur riche       TinyMCE                    7

  Uploads             PHP natif sécurisé         max 50 Mo

  Multilingue         CodeIgniter Language       FR/EN

  Sécurité            CSRF, Argon2, RoleFilter   Natif CI4
  ------------------------------------------------------------------------

**Exigences fonctionnelles détaillées**

**2.1 Page d'Accueil (priorité esthétique & hiérarchique absolue)**

**Objectif** : Première impression forte, institutionnelle, respectueuse
de la hiérarchie républicaine camerounaise.

**Éléments obligatoires (immédiatement visibles)** :

-   **Logo** : Armoiries officielles du Cameroun (vectoriel, haut
    gauche, fixe).

-   **Section Autorités** (pyramide visuelle -- grid Bootstrap
    responsive) :

  -------------------------------------------------------------------------------------
  **Rang**   **Autorité**   **Titre         **Citation (exemples       **Photo (source
                            officiel**      officiels/adaptés)**       officielle)**
  ---------- -------------- --------------- -------------------------- ----------------
  1          S.E. Paul BIYA Président de la « L'éducation représente   prc.cm
                            République      la plus grande part du     
                                            budget de l'État. C'est    
                                            dire l'importance que nous 
                                            attachons à votre          
                                            formation. »               

  2          S.E. Joseph    Premier         « J'invite tous les        spm.gov.cm
             DION NGUTE     Ministre, Chef  acteurs de l'éducation à   
                            du Gouvernement plus d'abnégation pour que 
                                            nos enfants aient une      
                                            excellente année scolaire. 
                                            »                          

  3          Pr. Pauline    Ministre des    « La modernisation de      minesec.gov.cm
             Nalova LYONGA  Enseignements   l'éducation est une        
                            Secondaires     réalité. Nous équipons nos 
                                            écoles pour préparer nos   
                                            enfants à l'avenir. »      

  4          Secrétaire     Secrétaire      « La qualité de            minesec.gov.cm
             Général        Général         l'enseignement secondaire  
             MINESEC                        est notre priorité         
             (Pierre Fabien                 absolue. »                 
             NKOT)                                                     

  5          Mme Thamar     Déléguée        « Notre objectif est de    Photo officielle
             EBOA née       Régionale DRES  faire du Littoral la       DRES / Cameroon
             Ndengue Mbongo Littoral        référence nationale en     Tribune
                                            matière d'enseignement     
                                            secondaire. »              
  -------------------------------------------------------------------------------------

-   Disposition : cartes portrait + citation (la Déléguée plus grande,
    mise en valeur).

-   **Hero banner** : fond subtil (carte Littoral + écoles
    emblématiques) + slogan « L'Éducation, pilier du Littoral ».

-   **Message de bienvenue** de la Déléguée (texte + photo + vidéo embed
    optionnelle).

-   **Actualités récentes** (3-4 cartes carousel).

-   **Accès rapide** (boutons colorés) : Ressources • Audience • Suivi
    dossier • Espace Personnel • Carte.

-   **Chiffres clés** (animés) : établissements, enseignants, élèves
    (éditables via admin).

-   **Mini-carte interactive** (Leaflet, 4-6 marqueurs exemples).

**Design** : couleurs officielles (vert #009739, rouge #D21034, jaune
#FCD116), animations légères (fade-in), mobile-first.

**2.2 Ressources Pédagogiques**

**Deux espaces distincts mais unifiés** :

1.  **Ressources disciplinaires** (inspecteurs)

    -   Upload par discipline (Maths, Français, SVT, etc.)

    -   Formats : PDF, vidéo (\<50 Mo), audio, image, liens
        YouTube/Vimeo, ZIP

    -   Métadonnées : niveau (6e-Terminale), thème, objectifs

    -   Téléchargement + commentaires (modérés)

    -   Filtres avancés + recherche globale

2.  **Ressources administratives** (service du personnel)

    -   Circulaires, notes de service, modèles de documents

    -   Téléchargement uniquement (pas de commentaires)

**Mini-plateforme de formation asynchrone** (Moodle-like ultra
simplifié) :

-   Modules créés par inspecteurs (titre, objectifs, contenu
    Markdown/HTML, fichiers, quiz 5-10 QCM/true-false)

-   Inscription libre par enseignants

-   Progression (lu / quiz validé)

-   Certificat PDF automatique à 80 % minimum

**2.3 Espace Personnel Connecté**

**Inscription** : libre pour personnels Littoral (matricule + validation
admin manuelle ou semi-auto) **Profil** : photo, matricule, nom/prénom,
téléphone, établissement, grade, disciplines enseignées, département
**Tableau de bord** :

-   Stats personnelles (ressources téléchargées, modules suivis,
    contributions)

-   Graphiques Chart.js (ex. : téléchargements mensuels)

-   Dernières ressources + événements + idées publiées

**Fonctionnalités** :

-   Forum fermé (catégories : pédagogique, administratif, bonnes
    pratiques)

-   Boîte à idées (anonyme ou nominative, modérée, likes, publication
    des meilleures)

-   Dépôt de fichiers vers services (accusé réception)

-   Modèles de documents pré-remplis (demande congé, rapport, etc.)

**2.4 Carte Interactive des Établissements**

**Technologie** : Leaflet.js (open source, sans clé API)
**Fonctionnalités** :

-   Marqueurs par établissement (nom, type, département, effectif,
    contact)

-   Filtres : département (Wouri, Moungo, etc.), type
    (public/privé/technique/général)

-   Popup info au clic

-   Gestion admin : ajout/suppression marqueurs

**Données** : \~480 établissements (à alimenter admin ou import CSV)

**2.5 Services aux Usagers (sans connexion obligatoire)**

**Demande d'audience** :

-   Créneaux affichés (gérés admin)

-   Formulaire : nom, motif, date souhaitée, téléphone/WhatsApp

-   Confirmation manuelle (email/SMS/WhatsApp)

**Suivi de dossier** :

-   Saisie référence + catégorie

-   Affichage statut en temps réel + historique

**Contact responsable** : formulaire par service → email direct
**Messages anonymes** au Délégué → boîte dédiée

**2.6 Espace d'Échange Fermé (Forum)**

-   Catégories thématiques (modérables)

-   Sujets + réponses

-   Accessible uniquement aux connectés (personnels)

**2.7 Sécurité & Non-Fonctionnel**

-   Responsive 100 % (mobile-first)

-   Multilingue FR/EN (switcher navbar)

-   Sécurité : CSRF, XSS, hash Argon2, upload sécurisé (ext + taille +
    scan)

-   Performance : cache CI4, images optimisées

-   Accessibilité : WCAG 2.1 AA

-   SEO : URLs propres, meta, sitemap

**Spécifications Techniques Détaillées**

**3.1 Schéma de Base de Données MySQL (8 tables principales +
utilitaires)**

Toutes les tables utilisent utf8mb4_unicode_ci. Clés étrangères avec ON
DELETE CASCADE où pertinent. Indexes optimisés.

**Tables principales :**

1.  **users**

    -   id (BIGINT PK)

    -   matricule (VARCHAR unique)

    -   email (VARCHAR unique)

    -   password (VARCHAR -- Argon2)

    -   role (ENUM : visiteur, personnel, inspecteur, service_personnel,
        admin)

    -   photo, is_active, email_verified_at, created_at, updated_at

2.  **profiles**

    -   user_id (FK users)

    -   nom, prenom, telephone, etablissement_id, grade, disciplines
        (JSON), departement

3.  **establishments** (carte interactive)

    -   id, nom, type (public/prive/technique/general), departement,
        latitude, longitude, effectif, contact

4.  **resources** (pédagogiques + administratives + modules)

    -   id, type (disciplinary/administrative/training_module), title,
        description, discipline, niveau, files (JSON), uploaded_by (FK),
        is_published, views, downloads

5.  **comments**

    -   resource_id (FK), user_id (FK), content, is_moderated

6.  **training_modules** & **training_enrollments**

    -   Modules : title, content (LONGTEXT), quiz (JSON), created_by

    -   Enrollments : module_id, user_id, progress_percentage,
        quiz_score, certificate_issued

7.  **ideas** (boîte à idées)

    -   title, content, user_id (nullable pour anonyme), is_anonymous,
        status, likes

8.  **forum_categories / forum_topics / forum_posts**

**Tables services :**

-   audience_requests

-   dossier_tracking (reference unique + statut + historique JSON)

-   file_deposits

-   news, events, settings (clé/valeur pour chiffres clés, créneaux
    audience, etc.)

**Indexes principaux** : email, matricule, role, discipline,
departement, reference (dossier).

**3.2 Rôles & Permissions (Matrix complète)**

  ------------------------------------------------------------------------------------------------------------
  **Rôle**      **Pages       **Dashboard   **Upload       **Modération**   **Back-office   **Statistiques**
                publiques**   personnel**   ressources**                    admin**         
  ------------- ------------- ------------- -------------- ---------------- --------------- ------------------
  Visiteur      Oui           Non           Non            Non              Non             Non

  Personnel /   Oui           Oui           Non            Non              Non             Perso
  Enseignant                                                                                

  Inspecteur    Oui           Oui           Oui (sa        Oui (sa          Partiel         Perso + régionale
  Pédagogique                               discipline)    discipline)                      

  Service du    Oui           Oui           Oui (admin)    Non              Partiel         Régionale
  Personnel                                                                                 

  Admin DRES    Oui           Oui           Oui            Oui globale      Oui total       Régionale complète
  ------------------------------------------------------------------------------------------------------------

**Implémentation** : RoleFilter (CodeIgniter Filter) + session +
vérification dans chaque controller.

**3.3 Flux Utilisateurs Principaux (diagrammes textuels)**

**Flux 1 -- Demande d'audience** Visiteur → /services/request-audience →
Formulaire → Enregistrement + email admin → Confirmation manuelle
(WhatsApp/SMS)

**Flux 2 -- Ressource + Formation** Connecté → /resources ou /training →
Liste filtrée → Téléchargement ou inscription module → Progression +
quiz → Certificat PDF auto

**Flux 3 -- Suivi dossier** Visiteur → /services/track-file → Saisie
référence → Affichage statut + historique JSON

**Flux 4 -- Upload ressource (inspecteur)** Connecté (inspecteur) →
/admin/resources → Formulaire + fichiers multiples → Publication
immédiate + notification aux abonnés

**Flux 5 -- Carte interactive** Visiteur → /map → Leaflet + filtres Ajax
→ Clic marqueur → Popup complet

**3.4 Sécurité & Conformité**

-   Protection CSRF (CI4 natif)

-   Hash mots de passe Argon2

-   Uploads : extension whitelist + taille max 50 Mo + répertoire
    writable/uploads

-   2FA optionnel pour admins

-   Conformité RGPD-like (consentements, droit à l'oubli)

-   Logs d'activité (optionnel)

**3.5 Performance & Hébergement**

-   Cache des vues et requêtes (CI4 Cache)

-   Images optimisées + CDN possible

-   Chargement \< 2 secondes

-   Hébergement recommandé : VPS ou hébergement mutualisé PHP 8.1+ /
    MySQL 8 / SSL

-   Backup quotidien (mysqldump)

**3.6 Plan de Déploiement**

1.  Installation CodeIgniter 4 vierge

2.  Exécution du script setup_dres_littoral.php

3.  Configuration .env (base de données)

4.  php spark migrate

5.  php spark db:seed AdminSeeder

6.  Upload photos autorités + armoiries dans /public/assets/images/

7.  Mise en production (changement baseURL, suppression index.php)

**4.1 Plan de Tests & Recette**

**Types de tests obligatoires :**

  -----------------------------------------------------------------------------------
  **Type de test**  **Outils / Méthode**         **Couverture       **Responsable**
                                                 attendue**         
  ----------------- ---------------------------- ------------------ -----------------
  Tests unitaires   PHPUnit (CI4)                Auth, upload, quiz Développeur

  Tests             Manuel + Selenium            Tous les flux      Testeur
  fonctionnels      (optionnel)                  utilisateurs       

  Tests responsive  Chrome DevTools +            Mobile, tablette,  Testeur
                    BrowserStack                 desktop            

  Tests de sécurité OWASP ZAP + manuel           CSRF, upload,      Admin DRES
                                                 injection          

  Tests de charge   Apache JMeter (100           Page d'accueil +   Optionnel
                    utilisateurs simulés)        carte              

  Tests             WAVE + axe DevTools          WCAG 2.1 AA        Testeur
  d'accessibilité                                                   
  -----------------------------------------------------------------------------------

**Scénarios critiques à valider :**

-   Demande d'audience + confirmation

-   Upload ressource par inspecteur + notification

-   Suivi de dossier avec référence

-   Quiz formation + génération certificat

-   Accès back-office selon rôle

-   Carte Leaflet avec filtres

**Recette finale** : Validation par la Déléguée + 2 inspecteurs + 5
enseignants testeurs.

**4.2 Guide d'Administration (Back-office)**

**Accès** : /admin (rôle admin / inspecteur / service_personnel)

**Fonctionnalités admin principales :**

-   Dashboard régional avec stats Chart.js

-   Gestion utilisateurs (validation matricule, modification rôle)

-   Gestion ressources (upload, modération, publication)

-   Création modules de formation + quiz

-   Gestion carte interactive (ajout/suppression établissements)

-   Gestion audiences (confirmation, refus)

-   Gestion actualités & calendrier FullCalendar

-   Paramètres site (chiffres clés, créneaux audience)

**Procédure de maintenance quotidienne :**

-   Vérifier nouvelles demandes d'audience

-   Modérer commentaires et idées

-   Mettre à jour chiffres clés

-   Sauvegarde base (mysqldump)

**4.3 Guide Utilisateur**

**Pour les personnels (enseignants, chefs d'établissement) :**

1.  Inscription → validation admin

2.  Compléter profil (photo + disciplines)

3.  Accéder aux ressources et modules de formation

4.  Participer au forum et à la boîte à idées

5.  Déposer fichiers vers services

6.  Suivre ses statistiques personnelles

**Pour le grand public :**

-   Consulter actualités et carte des établissements

-   Demander audience

-   Suivre un dossier avec référence

-   Envoyer message anonyme au Délégué

**4.4 Annexes**

**Annexes 1 -- Citations officielles validées**

-   Paul Biya, Joseph Dion Ngute, Pauline Nalova Lyonga, Pierre Fabien
    Nkot, Thamar Eboa (toutes intégrées dans le code).

**Annexes 2 -- Chiffres clés (à actualiser annuellement)**

-   Établissements : \~480

-   Enseignants : \~11 500

-   Élèves : \~240 000

**Annexes 3 -- Maquettes textuelles des pages clés**

-   Accueil (pyramide autorités)

-   Carte interactive

-   Module de formation avec quiz

**Annexes 4 -- Liste des fichiers créés par le script** (8 migrations +
25+ controllers/views/models)

**4.5 Planning de Mise en Ligne & Maintenance**

**Phase 1** (1 semaine) : Installation + script + migrations **Phase 2**
(1 semaine) : Ajout des photos officielles + contenus réels **Phase 3**
(1 semaine) : Tests + formation des admins **Phase 4** : Mise en ligne
officielle (domaine dres-littoral.cm)

**Maintenance** :

-   Sauvegarde quotidienne

-   Mise à jour CodeIgniter / Bootstrap 1 fois par trimestre

-   Sauvegarde manuelle avant chaque rentrée scolaire
