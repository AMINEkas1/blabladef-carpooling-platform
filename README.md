Continuation du projet de covoiturage pour les militaires. Lien de l'ancien github : https://github.com/PetiteCarotte/App_Covoit

Projet développé par : ABDOU Imane, AITHAMADI Outman, KASSEMI Mohamed Amine, WILD Aljoscha et SAURET Ewenn.


Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   # 🚗 BlaBlaDef - Système de Covoiturage Militaire (BA 705)  BlaBlaDef est une application web en **Laravel 11** qui aide les militaires de la BA 705 à organiser du covoiturage en analysant automatiquement leurs ordres de mission.  ## 📋 Qualité du Projet (Critères d'Audit)  - **Optimisation Algorithmique :** Réduction de la complexité brute vers une approche optimisée $O(n^2)$ avec pré-calcul des données.  - **Tests Automatisés :** Tests unitaires et feature (PHPUnit) pour assurer la fiabilité des processus critiques.  - **Sécurité :** Validation stricte des entrées backend, protection contre les injections et gestion des contraintes SQLite pour la CI.  - **CI/CD :** Pipeline d'intégration continue automatisé via GitHub Actions.  - **Éco‑conception :** Réduction de 90% de la charge CPU (temps de calcul réduit de 33s → 3.5s pour 2000 missions).  ## 🛠️ Installation  ### Prérequis  - PHP 8.2+  - Composer  - Node.js + NPM  ### Étapes d'installation  1. **Cloner le projet**  2. **Installer les dépendances PHP :**     ```bash     composer install   `

1.  Bashnpm install
    
2.  Bashcp .env.example .envphp artisan key:generate
    
3.  Bashphp artisan migrate
    

 Lancement
------------

Ouvrir 2 terminaux :

*   Bashphp artisan serve
    
*   Bashnpm run dev
    

**Accès local :** [http://127.0.0.1:8000](http://127.0.0.1:8000/)

 Données & Benchmarks
-----------------------

L’application gère facilement de gros volumes (testée et validée sur +2000 missions).

Importation
-----------

*   **Import CSV :** Via MissionImportController. Nettoyage des dates, extraction des codes postaux via Regex, et association automatique aux communes.
    
*   Bashphp artisan db:seed --class=MissionMassiveSeeder
    

Algorithme de regroupement
--------------------------

*   **Calcul spatial :** Formule de Haversine (distance sphérique).
    
*   **Paramètres :** Rayon (15 km) et Tolérance horaire (2 h) ajustables.
    
*   **Optimisation technique :** Usage de strtotime() en pré-calcul pour éviter l'instanciation massive d'objets Carbon dans les boucles imbriquées.
    

🧪 Tests et Qualité logicielle
------------------------------

Lancer tous les tests de sécurité et de logique :

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   php artisan test   `

_Un pipeline CI/CD (.github/workflows/laravel.yml) exécute automatiquement ces tests à chaque push sur GitHub pour garantir la stabilité du code._

