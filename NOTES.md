Reponse "Symfony · make:crud et les relations"

Exercise - Générer le CRUD 
2.3 Différences entre CritiqueController et FilmController

1. La route
* CritiqueController : 
- #[Route('/critique')] est écrit au-dessus de la classe
- on peut changer le début de toutes les adresses à un seul endroit

* FilmController : 
- /films est répété sur chaque route.

2. Les méthodes : 
* CritiqueController : 
- chaque route précise ses méthodes (GET, POST)
* FilmController : 
- les routes ne précisent aucune méthode.


