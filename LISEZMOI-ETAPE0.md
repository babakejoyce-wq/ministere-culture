# Kit étape 0 — Ministère de la Culture et des Industries Créatives

Projet pédagogique : contenus fictifs. Ce kit contient les migrations (12 tables du MLD), les modèles,
les seeders, le middleware admin, les routes séparées (public / admin) et les deux layouts.

## À faire dans l'ordre (personne A)

1. Créer le projet Laravel (11 ou plus récent) et la base MySQL `ministere_culture`.
2. Installer Breeze : composer require laravel/breeze --dev
                      php artisan breeze:install blade
3. Copier le CONTENU de ce dossier dans la racine du projet (fusionner, accepter de remplacer
   routes/web.php et database/seeders/DatabaseSeeder.php). À faire APRÈS Breeze.
4. Brancher le middleware : dans bootstrap/app.php, ajouter dans withMiddleware :
       $middleware->alias(['admin' => \App\Http\Middleware\IsAdmin::class]);
5. Supprimer l'inscription publique : dans routes/auth.php, retirer les deux routes
   register (GET et POST) pour que personne ne puisse se créer un compte.
6. php artisan storage:link
7. php artisan migrate:fresh --seed
8. npm install && npm run dev  (et php artisan serve dans un autre terminal)
9. Tester : http://127.0.0.1:8000 (accueil) puis /login avec
       admin@culture-creative.test / password   (compte de démonstration)

## Vérifications
- /admin sans être connecté : redirection vers /login.
- Connecté en admin : tableau de bord avec les compteurs.
- Un utilisateur dont role n'est pas « admin » reçoit une erreur 403 sur /admin.
