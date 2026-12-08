Q1: Le dossier vendor/ contient toutes les dépendances PHP installées par Composer. Il peut être volumineux parce qu’il contient beaucoup de fichiers et de bibliothèques. On ne le pousse généralement pas sur GitHub, car les dépendances peuvent être réinstallées avec composer install à partir de composer.lock
exercice 2 : Route::get('/', function () {
    return view('welcome');
    .env : sqllite
    il y a 3 migrations dans database/migrations.
    Dans User.php, les champs indiqués dans Fillable sont : name, email et password
    Q1 : Le fichier .env contient des informations sensibles (secrets) et des paramètres propres à chaque machine (comme APP_KEY, ou les identifiants de la base de données et du serveur mail), il ne doit donc jamais être rendu public. Le dossier vendor/ est très volumineux et peut être régénéré à tout moment avec la commande composer install, il est donc inutile de le versionner avec Git.
Q2 : On obtient une erreur 404 Not Found, car aucune route définie dans routes/web.php ne correspond à l'URL /helo.
Q3 : Le paramètre {name} ne capture qu'un seul segment d'URL. Comme /hello/a/b comporte deux segments après /hello, aucune route ne correspond et Laravel renvoie une erreur 404 Not Found.
Q4 : La page affiche littéralement le texte <marquee>Bob sans aucun effet de défilement. La syntaxe Blade {{ }} échappe automatiquement les balises HTML, ce qui protège l'application contre les failles d'injection XSS (Cross-Site Scripting).