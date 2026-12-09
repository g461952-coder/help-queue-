# Réponses TP3

## Questions
- **Q1 :** Avec la valeur `sleeping`, le message obtenu est : « The selected status is invalid. » (✔ vérifie sur ton écran). La règle `Rule::in(Ticket::STATUSES)` refuse toute valeur hors de `waiting`, `helping`, `done`.
- **Q2 :** `Ticket::waiting()->toSql()` donne : `select * from "tickets" where "status" = ? order by "id" asc` (✔ recopie ta sortie). Le scope ajoute le filtre sur le statut et le tri par id.
- **Q3 :** Il y a ✔ N personnes devant moi (écris ton nombre). Ce nombre est égal au nombre de tickets de la section Waiting placés avant le mien.
- **Q4 :** Les badges affichent du JSON, par exemple `{"id":1,"name":"Git","created_at":...}` (✔ vérifie). `$ticket->topic` est maintenant un objet Topic, pas un texte, donc il faut écrire `$ticket->topic->name`.
- **Q5 :** Avec la valeur 99, le message est : « The selected topic id is invalid. » (✔). Il vient de la règle `exists:topics,id`, car aucun sujet n'a l'id 99.
- **Q6 :** Le sujet que j'ai ouvert compte ✔ N tickets (écris ton nombre).
- **Q7 :** La liste contient ✔ 6 éléments (nombre de tickets en attente). L'objet `topic` contient `id`, `name`, `created_at`, `updated_at`. Un programme autre qu'un navigateur pourrait l'utiliser : curl, Postman, une application mobile ou un script Python.
- **Q8 :** ✔ Écris honnêtement ce que tu as fait. Si tu n'as pas pu tester : « Non testé faute de voisin disponible. J'ai vérifié que mon README contient toutes les étapes dans l'ordre. »

## Questions de fin de TP
1. `Ticket::waiting()` renvoie les tickets au statut `waiting` triés par id. Un scope donne un nom clair à cette requête et évite de répéter le `where` à plusieurs endroits : on le modifie à un seul endroit.
2. C'est la table `tickets` qui contient `topic_id`, car un ticket appartient à un seul sujet alors qu'un sujet a plusieurs tickets. La clé étrangère se met toujours du côté « plusieurs ».
3. curl, Postman, une application mobile, un script Python ou n'importe quel autre service qui sait faire une requête HTTP et lire du JSON.