# Kit « design de l'espace admin » (personne A)

Même identité que le site public (bordeaux, or, crème, Playfair Display + Inter).
Aucun des 8 modules existants n'est modifié : leurs pages prennent le nouveau style automatiquement.

## Fichiers (à copier à la racine du projet, en remplaçant les existants)
- resources/views/layouts/admin.blade.php      (menu latéral + barre du haut)
- resources/views/admin/dashboard.blade.php    (tableau de bord)
- resources/views/layouts/guest.blade.php      (cadre de la page de connexion)
- resources/views/auth/login.blade.php         (connexion en français)
- resources/views/admin/partials/styles.blade.php, logo.blade.php, stars.blade.php (nouveaux)

## Remarques
- Le menu n'affiche que les modules dont la route existe : les liens
  Appels à projets, Candidatures, Messages et Comptes apparaîtront tout seuls
  quand ces modules seront ajoutés (noms de routes prévus :
  admin.appels-projets.*, admin.candidatures.*, admin.messages.*, admin.comptes.*).
- Le menu mobile utilise Alpine.js, déjà fourni par Laravel Breeze (resources/js/app.js).
