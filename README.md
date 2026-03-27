#  BlaBlaDef - Système de Covoiturage Militaire (BA 705)

> Application web développée en **Laravel 11** pour faciliter le covoiturage entre militaires de la BA 705, en exploitant automatiquement les ordres de mission.

 **Ancien dépôt GitHub :**  
https://github.com/PetiteCarotte/App_Covoit

 **Projet développé par :**  
- ABDOU Imane  
- AITHAMADI Outman  
- KASSEMI Mohamed Amine  
- WILD Aljoscha  
- SAURET Ewenn  

---

##  Qualité du Projet (Critères d'Audit)

-  **Optimisation Algorithmique :**  
  Réduction de la complexité vers une approche optimisée en **O(n²)** avec pré-calcul des données.

-  **Tests Automatisés :**  
  Tests unitaires et fonctionnels avec **PHPUnit** pour garantir la fiabilité.

- **Sécurité :**  
  - Validation stricte des entrées backend  
  - Protection contre les injections  
  - Gestion des contraintes SQLite pour la CI  

-  **CI/CD :**  
  Pipeline automatisé avec **GitHub Actions**.

-  **Éco-conception :**  
  Réduction de **90 % de la charge CPU**  
  (temps de calcul : **33s → 3.5s** pour 2000 missions)

---

##  Installation

###  Prérequis

- PHP 8.2+
- Composer
- Node.js + NPM

---

###  Étapes d'installation

```bash
# 1. Cloner le projet
git clone <url-du-projet>
cd <nom-du-projet>

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances front
npm install

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Lancer les migrations
php artisan migrate

Lancement de l'application
--------------------------

Ouvrir **2 terminaux** :

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   # Terminal 1php artisan serve   `

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   # Terminal 2npm run dev   `

 **Accès local :**[http://127.0.0.1:8000/](http://127.0.0.1:8000/)

 Données & Benchmarks
-----------------------

L’application supporte des volumes importants :✔️ Testée avec **+2000 missions**

 Importation des données
--------------------------

###  Import CSV

*   Via MissionImportController
    
*   Nettoyage automatique :
    
    *   Formats de dates
        
    *   Extraction des codes postaux (Regex)
        
    *   Association aux communes
        

###  Seed massif

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   php artisan db:seed --class=MissionMassiveSeeder   `

 Algorithme de regroupement
-----------------------------

*    **Calcul spatial :**Utilisation de la **formule de Haversine** (distance sphérique)
    
*    **Paramètres :**
    
    *   Rayon : **15 km**
        
    *   Tolérance horaire : **2 heures**_(configurables)_
        
*    **Optimisation technique :**
    
    *   Utilisation de strtotime() en pré-calcul
        
    *   Évite la création massive d’objets **Carbon** dans les boucles
        

🧪 Tests et Qualité logicielle
------------------------------

Lancer tous les tests :

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   php artisan test   `

 Inclut :

*   Tests de sécurité
    
*   Tests métier
    
*   Tests fonctionnels
    

 **CI/CD :**Un pipeline (.github/workflows/laravel.yml) exécute automatiquement les tests à chaque push pour garantir la stabilité du projet.

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML
