# Déploiement de l'Application Moodle avec Docker Compose

## Comment déployer l'application ?

1. Utiliser Docker Compose pour déployer l'application :
    ```bash
    docker compose up -d
    ```

2. Accéder à l'application avec l'adresse IP du serveur :
    ```plaintext
    http://<my-ip>:8080
    ```

3. Se connecter avec le compte administrateur ou le compte doctorant :
    - Administrateur : `admin:adminCT-89`
    - Doctorant : `doctorant:doctorantCT-89`

4. Pour voir le plugin avec le compte doctorant :
    ```plaintext
    http://<my-ip>:8080/local/study_tracker
    ```

5. Veuillez me contacter pour savoir comment créer des nouveaux comptes doctorants, superviseurs, etc.

## Structure du Docker Compose et du Projet

- Le Docker Compose contient quatre fichiers :
  - Un pour le service Moodle (Apache)
  - Un pour la base de données (MariaDB)
  - Un pour le service cron
  - Un pour le cache Redis

- Pour Moodle, il y a un Dockerfile qui :
  - Ajoute le code source Moodle
  - Télécharge toutes les extensions PHP requises
  - Installe le projet
  - Ajoute le plugin ainsi que le thème

- Pour MariaDB, il y a un script d'initialisation qui configure les paramètres nécessaires pour le projet.

## Historique du Projet

- Le document expliquant les différentes étapes de la conteneurisation est accessible via : `./historique-projet.pdf`