# Réponses TP1

## Exercice 2 : Lecture du projet
- **routes/web.php** : `Route::get('/', function () { return view('welcome'); });`
- **.env** : `DB_CONNECTION=sqlite`
- **database/migrations/** : 3 fichiers de migration par défaut (users, cache, jobs).
- **app/Models/User.php** : `'name'`, `'email'`, `'password'`

## Questions
- **Q1 :** Le fichier `.env` contient des informations sensibles (secrets) et des paramètres propres à chaque machine (comme `APP_KEY` ou les identifiants de base de données et de mail), il ne doit donc jamais être rendu public. Le dossier `vendor/` est très volumineux et peut être régénéré avec `composer install`, il est donc inutile de le versionner.
- **Q2 :** On obtient une erreur **404 Not Found**, car aucune route définie dans `routes/web.php` ne correspond à `/helo`.
- **Q3 :** Le paramètre `{name}` ne capture qu'un seul segment d'URL. Comme `/hello/a/b` comporte deux segments, aucune route ne correspond et Laravel renvoie une erreur **404 Not Found**.
- **Q4 :** La page affiche littéralement le texte `<marquee>Bob` sans effet de défilement. La syntaxe Blade `{{ }}` échappe automatiquement le HTML, ce qui protège contre les failles d'injection XSS.
- **Q5 :** La table `tickets` contient **7 colonnes** : `id`, `name`, `topic`, `description`, `status`, `created_at` et `updated_at`. Les deux dernières ont été générées par `$table->timestamps()`.
- **Q6 :** `Add [name] to fillable property to allow mass assignment on [App\Models\Ticket].`
- **Q7 :** Mon ticket porte le **numéro 4**, car la liste est triée par date de création (`orderBy('created_at')`, du plus ancien au plus récent) et mon ticket a été créé en dernier.

## Questions de fin de TP
1. **Parcours d'une requête `/tickets` :** La requête passe d'abord par `routes/web.php`, qui appelle la méthode `index` de `TicketController`. Le contrôleur interroge la base de données via le modèle `Ticket`, puis transmet les données à la vue `tickets/index.blade.php`, qui hérite de `layouts/app.blade.php`.
2. **Utilité des migrations :** Une migration décrit la structure d'une table sous forme de code. Elle est versionnée dans Git, reproductible à l'identique sur n'importe quelle machine et beaucoup plus fiable que de créer les tables manuellement.
3. **Rôle de `$fillable` :** Sans `$fillable`, Laravel bloque l'assignation de masse (*mass assignment*) par sécurité, afin d'empêcher des utilisateurs malveillants de modifier des champs sensibles qu'ils ne devraient pas pouvoir définir.