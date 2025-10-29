RLC Services : Plateforme Web de Solutions TIC 


Voir le Projet en Ligne (Live Demo) (https://jerome-byte.github.io/rlc/)

 Aperçu

RLC Services est une plateforme web conçue pour une entreprise fictive proposant des solutions en Réseau, Logiciel et Communication (TIC), incluant une boutique en ligne pour l'équipement. Ce projet met en œuvre une solution complète allant de l'interface utilisateur intuitive à l'architecture Back-End.

 Technique

Ce projet est une solution  développée avec les technologies suivantes :

 Rôle  Technologie(s)  Notes Clés 
 Front-End: HTML5, CSS3 (Flexbox/Grid), JavaScript natif Conception responsive et implémentation des principes UX/UI. 
 Back-End (API): PHP  Développement d'une API pour la logique métier et les communications serveur. 
 Base de Données: SQL (MySQL) Gestion des données de la boutique (produits) et des requêtes. 
 Communication :PHP Mailer Gestion sécurisée de l'envoi d'e-mails (formulaire de contact, confirmation). 
 Outils: Git/GitHub Versionnement et déploiement via GitHub Pages. 

Fonctionnalités et Points Forts

Gestion des Données (CRUD) : Architecture de la base de données SQL pour stocker et récupérer les informations de la Boutique et des Services.
Système d'Envoi de Mails :  Implémentation d'une fonction PHP sécurisée pour envoyer des e-mails depuis le formulaire de contact (montrant la gestion des communications serveur).
Design Responsive et UX/UI : Interface adaptée à tous les écrans, avec une attention particulière à la navigation fluide entre les différentes catégories (Réseau, Logiciel, Communication).
 Architecture Modulaire : Séparation claire entre les fichiers Front-End et la logique Back-End en PHP pour faciliter la maintenance et l'évolution.

 Défis Techniques Relevés

Sécurisation du Formulaire : J'ai mis en place des vérifications côté serveur en PHP pour valider les entrées et prévenir les injections SQL lors du traitement des formulaires.
Maintien de la Cohérence Visuelle  J'ai utilisé des variables CSS pour garantir une identité visuelle cohérente sur toutes les pages, conformément aux principes de l'UI.

Installation Locale

Pour faire tourner ce projet sur votre machine (nécessite un environnement PHP comme XAMPP ou WAMP) :

1.  Cloner le dépôt :
    ```bash
    git clone [https://github.com/jerome-byte/rlc.git](https://github.com/jerome-byte/rlc.git)
    ```
2.  Configuration de la Base de Données :
     Créez une base de données MySQL nommée `rlc_db`.
     Importez le fichier `database/rlc_db.sql` (ou l'équivalent) pour initialiser les tables (produits, services).
3.  Configuration du Back-End (PHP) :
     Modifiez le fichier de configuration `config/db.php` (ou similaire) avec vos identifiants locaux (`utilisateur`, `mot_de_passe`).
    * Assurez-vous que votre serveur local PHP est actif.

4.  Accès : Ouvrez le projet dans votre navigateur via l'adresse du serveur local (ex: `http://localhost/rlc/index.html`).