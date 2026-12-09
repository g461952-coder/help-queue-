# Réponses TP2

## Exercice 7 : Liste des routes (\php artisan route:list --path=tickets\)

### Avant \Route::resource\
\\\	ext

  GET|HEAD   tickets .................................................................................................. tickets.index ÔÇ║ TicketController@index
  POST       tickets .................................................................................................. tickets.store ÔÇ║ TicketController@store
  GET|HEAD   tickets/create ......................................................................................... tickets.create ÔÇ║ TicketController@create
  GET|HEAD   tickets/{ticket} ........................................................................................... tickets.show ÔÇ║ TicketController@show
  DELETE     tickets/{ticket} ..................................................................................... tickets.destroy ÔÇ║ TicketController@destroy

                                                                                                                                            Showing [5] routes

\\\

### Après \Route::resource\
\\\	ext

  GET|HEAD   tickets .................................................................................................. tickets.index ÔÇ║ TicketController@index
  POST       tickets .................................................................................................. tickets.store ÔÇ║ TicketController@store
  GET|HEAD   tickets/create ......................................................................................... tickets.create ÔÇ║ TicketController@create
  GET|HEAD   tickets/{ticket} ........................................................................................... tickets.show ÔÇ║ TicketController@show
  DELETE     tickets/{ticket} ..................................................................................... tickets.destroy ÔÇ║ TicketController@destroy

                                                                                                                                            Showing [5] routes

\\\

## Questions
- **Q1 :** Non, les noms et contenus des tickets ne sont pas les mêmes. La factory utilise \ake()\, qui génère des données aléatoires différentes à chaque exécution de \php artisan migrate:fresh --seed\.
- **Q2 :** On obtient une erreur **404 Not Found**. C'est la liaison automatique de modèle (*Route Model Binding*) de Laravel dans la signature \show(Ticket $ticket)\ qui recherche automatiquement l'enregistrement correspondant en base et renvoie une 404 s'il n'existe pas.
- **Q3 :** On obtient une erreur **404 Not Found**. Comme Laravel évalue les routes de haut en bas, \/tickets/{ticket}\ (placé avant \/tickets/create\) a intercepté l'URL en considérant \"create"\ comme l'identifiant d'un ticket inexistant.
- **Q4 :** Sans \@csrf\, Laravel renvoie l'erreur **419 Page Expired**. Ce jeton protège l'application contre les attaques **CSRF** (*Cross-Site Request Forgery*), empêchant un site externe malveillant d'envoyer des requêtes POST à la place d'un utilisateur connecté.
- **Q5 :** Lors du deuxième essai (nom rempli, sujet vide), **le nom saisi reste conservé dans le champ**. C'est l'attribut \alue="{{ old('name') }}"\ dans la vue \create.blade.php\ qui récupère l'ancienne valeur flashée en session par Laravel après l'échec de la validation.
- **Q6 :** Il faut toujours valider côté serveur car un utilisateur peut facilement contourner les restrictions du navigateur (via les outils de développement, \curl\, ou Postman) pour envoyer des valeurs non autorisées comme \Cooking\. La validation côté serveur (\Rule::in(Ticket::TOPICS)\) est la seule barrière fiable pour garantir l'intégrité des données.
- **Q7 :** Le formulaire de suppression contient **deux champs cachés** (\	ype="hidden"\) :
  1. \_token\ (généré par \@csrf\) : contient le jeton de sécurité anti-CSRF vérifié par Laravel.
  2. \_method\ avec la valeur \DELETE\ (généré par \@method('DELETE')\) : permet de simuler une requête HTTP \DELETE\, car les formulaires HTML ne supportent nativement que \GET\ et \POST\.
- **Q8 :** Les deux tableaux de routes sont quasi identiques (mêmes URI, méthodes HTTP, noms \	ickets.*\ et actions du contrôleur, avec \only(['index', 'create', 'store', 'show', 'destroy'])\ qui exclut \edit\ et \update\). \Route::resource\ fonctionne sans aucune modification du contrôleur car nos méthodes (\index\, \create\, \store\, \show\, \destroy\) et le paramètre \{ticket}\ respectent exactement les conventions RESTful standard de Laravel.

## Questions de fin de TP
1. **Pourquoi \/tickets/create\ répondait-il 404 avant le déplacement de sa route ?** Parce que Laravel lit les routes séquentiellement de haut en bas : la route dynamique \/tickets/{ticket}\ placée au-dessus capturait \create\ comme valeur du paramètre \{ticket}\, cherchait un ticket avec l'ID \"create"\ en base et renvoyait une erreur 404.
2. **Contre quoi \@csrf\ protège-t-il, et quelle erreur obtient-on sans lui ?** \@csrf\ protège contre les attaques **CSRF** (*Cross-Site Request Forgery*), où un site tiers force le navigateur d'un utilisateur authentifié à soumettre un formulaire à son insu. Sans ce jeton, Laravel bloque la requête avec une erreur **419 Page Expired**.
3. **Pourquoi la validation doit-elle se faire sur le serveur, même si le formulaire limite déjà les choix ?** Parce que les contrôles HTML côté client (attribut \equired\, listes \<select>\, longueurs max) peuvent être modifiés ou contournés très facilement par l'utilisateur (via l'inspecteur du navigateur ou une requête HTTP directe). La validation côté serveur est indispensable pour garantir la sécurité et la cohérence de la base de données.