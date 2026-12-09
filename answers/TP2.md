# Réponses TP2

## Exercice 7 : routes (`php artisan route:list --path=tickets`)

Avant `Route::resource` (cinq routes écrites à la main) :

```text
GET|HEAD  tickets ............ tickets.index   › TicketController@index
POST      tickets ............ tickets.store   › TicketController@store
GET|HEAD  tickets/create ..... tickets.create  › TicketController@create
GET|HEAD  tickets/{ticket} ... tickets.show    › TicketController@show
DELETE    tickets/{ticket} ... tickets.destroy › TicketController@destroy
```

Après `Route::resource(...)->only([...])` : même liste de cinq routes.

## Questions
- **Q1 :** Non, les noms sont différents. La factory utilise `fake()`, qui génère des données aléatoires à chaque exécution de `migrate:fresh --seed`.
- **Q2 :** On obtient une erreur 404. C'est la liaison automatique de modèle (route model binding) dans `show(Ticket $ticket)` qui cherche le ticket en base et renvoie une 404 s'il n'existe pas.
- **Q3 :** On obtient une 404. Laravel lit les routes de haut en bas : `/tickets/{ticket}` capturait `create` comme identifiant d'un ticket.
- **Q4 :** Sans `@csrf`, l'erreur est 419 Page Expired. Le jeton protège contre les attaques CSRF : un site externe ne peut pas envoyer de formulaire POST à la place de l'utilisateur.
- **Q5 :** Le nom tapé reste dans le champ grâce à `value="{{ old('name') }}"` dans `create.blade.php`.
- **Q6 :** L'utilisateur peut modifier le HTML (outils de développement, curl, Postman). Seule la validation serveur (`Rule::in`) garantit des données correctes.
- **Q7 :** Deux champs cachés : `_token` (jeton CSRF, généré par `@csrf`) et `_method` avec la valeur `DELETE` (généré par `@method('DELETE')`, car un formulaire HTML ne sait envoyer que GET ou POST).
- **Q8 :** Les URI, méthodes, noms et actions sont les mêmes, avec seulement les cinq routes autorisées par `only()`. `Route::resource` marche sans autre modification parce que nos méthodes (`index`, `create`, `store`, `show`, `destroy`) et le paramètre `{ticket}` suivent les conventions de Laravel.

## Questions de fin de TP
1. `/tickets/{ticket}` était placée avant `/tickets/create` et capturait `create` comme identifiant. Aucun ticket n'a cet id, d'où la 404.
2. `@csrf` protège contre les attaques CSRF. Sans lui, Laravel répond 419 Page Expired.
3. Le formulaire peut être contourné (outils de développement, requête directe). La validation serveur est la seule garantie fiable.