# Projet PRWB 2425 - Groupe g03 - Djote Forms

## Notes de version itération 1

### Liste des utilisateurs et mots de passes

* boverhaegen@epfc.eu, password "Password1,", utilisateur
* bepenelle@epfc.eu, password "Password1,", utilisateur
* xapigeolet@epfc.eu, password "Password1,", utilisateur
* mamichel@epfc.eu, password "Password1,", utilisateur
* A compléter...

### Liste des bugs connus

* Retour en arrière depuis la page affichant une instance. 
* Après la suppression d'une instance depuis la liste des instances, l'instance s'affiche encore, il faut raffraichit la page pour qu'elle ne s'affiche plus. 
* Les réponses aux questions de type long ne s'enregistre pas dans la bdd. 
* Après le message d'erreur de sauveagrde de l'instance en cours, les questions avec textearea ne reprennent pas le texte qu'on a tapé auparavant.
* Dans le view_form, lorsqu'on clique sur les fleches haut et bas, les questions permuttent mais on se retrouve ne haut de la page.     
* Caractère reponsive de l'application.

### URLs deploiement

* étudiant Hajji Fayssal :
  * URL : http://infolab.epfc.eu:58315/prwb_2425_g03/
  * Mot de passe : Zelda-Totk159
* étudiant Nom Prenom :
  * URL :
  * Mot de passe :
* étudiant Nom Prénom :
  * URL :
  * Mot de passe :

### Liste des fonctionnalités supplémentaires
Pas de fonctionnalités supplémentaires
### Divers


## Notes de version itération 2
Il manque deux fonctionnalités : je n’ai pas encore implémenté toutes les fonctionnalités prévues pour l’itération 2 :

* Propagation du critère de recherche
* Validations lors de l’ajout et de l’édition d’une question

J’ai cependant implémenté les fonctionnalités suivantes :

* Recherche fulltext dans la liste des formulaires
* Drag & drop des questions
* Gestion dynamique du déplacement d’une question via les boutons "up" et "down"
* Fenêtre modale de confirmation de suppression d’une question
* Dans l’analyse, graphique en forme de tarte et auto-soumission du formulaire

J’ai également corrigé plusieurs bugs de l’itération 1. Cependant, certains problèmes subsistent :

* Encore du code à factoriser, avec des méthodes trop longues
* Certains formulaires doivent encore être passés de POST à GET
* Manque de méthodes d’instance dans certaines classes
* Problèmes avec les réponses longues et les dates dans les instances
* Trop d’appels à des méthodes statiques du modèle
* Manque de PRG (Post/Redirect/Get)

## Notes de version itération 3

...