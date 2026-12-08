Q1: Le dossier vendor/ contient toutes les dépendances PHP installées par Composer. Il peut être volumineux parce qu’il contient beaucoup de fichiers et de bibliothèques. On ne le pousse généralement pas sur GitHub, car les dépendances peuvent être réinstallées avec composer install à partir de composer.lock
exercice 2 : Route::get('/', function () {
    return view('welcome');
    .env : sqllite
    il y a 3 migrations dans database/migrations.
    Dans User.php, les champs indiqués dans Fillable sont : name, email et password