# Audit de conformité - spec_site_dres.md
Date: 2026-03-09

## Résumé

- Implémenté (fonctionnel): 9 blocs
- Implémenté partiellement: 8 blocs
- Non implémenté / à compléter: 6 blocs

## Détail par module

1. Accueil (hiérarchie autorités, hero, chiffres, mini-carte)
- Statut: Partiel
- OK: hiérarchie visuelle + citations + mini-carte + key figures + accès rapides
- A compléter: animation des chiffres, carousel actualités strictement conforme, provenance officielle exhaustive des portraits
- Réf: `app/Views/home.php`, `app/Controllers/Home.php`

2. Carte interactive établissements (Leaflet + filtres + admin map)
- Statut: Implémenté
- OK: filtres département/type, popup info, endpoint JSON, CRUD admin map
- Réf: `app/Controllers/Map.php`, `app/Views/map/public.php`, `app/Controllers/Admin/Map.php`

3. Ressources pédagogiques (disciplinaires vs administratives)
- Statut: Partiel (amélioré)
- OK: séparation par type + classement disciplinaire par discipline
- A compléter: recherche globale + filtres avancés, règles métiers par rôle/disciplines plus fines
- Réf: `app/Controllers/Resources.php`, `app/Views/resources/index.php`, `app/Controllers/Admin/Resources.php`

4. Formation asynchrone (modules, quiz, certificat)
- Statut: Partiel
- OK: modules, progression, quiz, seuil 80%
- A compléter: génération PDF native (actuellement page HTML imprimable)
- Réf: `app/Controllers/Training.php`, `app/Views/training/certificate.php`

5. Tableau de bord personnel
- Statut: Partiel
- OK: sections stats, ressources récentes, événements, idées
- A compléter: séries Chart.js alimentées par données réelles (actuellement échantillon statique pour le graphe principal)
- Réf: `app/Controllers/Dashboard.php`, `app/Views/dashboard/index.php`

6. Forum fermé + boîte à idées + modération
- Statut: Implémenté
- OK: accès connecté, topics/posts, idées, likes, modération admin idées
- A compléter: modération plus granulaire sur forum (si exigée)
- Réf: `app/Controllers/Forum.php`, `app/Controllers/Ideas.php`, `app/Controllers/Admin/Ideas.php`

7. Services usagers publics
- Statut: Implémenté (base)
- OK: audience (WhatsApp inclus), suivi dossier par référence, message anonyme
- A compléter: intégration confirmation email/SMS/WhatsApp réelle (actuellement messages applicatifs)
- Réf: `app/Controllers/Services.php`, `app/Controllers/Contact.php`

8. Rôles et sécurité
- Statut: Partiel
- OK: RoleFilter, groupes routes protégés, hash Argon2id
- A compléter: restrictions métier détaillées (ex. inspecteur limité à sa discipline), validation MIME stricte homogène partout
- Réf: `app/Filters/RoleFilter.php`, `app/Config/Routes.php`

9. Internationalisation FR/EN
- Statut: Partiel
- OK: mécanisme de switch et locale
- A compléter: plusieurs vues ont encore du texte hardcodé non `lang(...)`
- Réf: `app/Views/*`, `app/Language/fr/App.php`, `app/Language/en/App.php`

10. Performance et non fonctionnel
- Statut: Partiel
- A compléter: cache CI4 des requêtes lourdes, vérification poids pages, audit accessibilité WCAG 2.1 AA, SEO (meta/sitemap) systématique

## Correctif critique découvert pendant audit

- Les contrôleurs admin étaient cassés (namespace `BaseController` non résolu).
- Correctif appliqué.
- Réf: `app/Controllers/Admin/*.php`
