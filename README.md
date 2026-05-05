# BlaBlaDef - Système de Covoiturage Militaire (BA 705)

Application web développée en **Laravel 11** pour faciliter le covoiturage entre militaires de la BA 705 (et de toute la France), en exploitant automatiquement les ordres de mission pour rationaliser la flotte automobile du Ministère.

**Ancien dépôt GitHub :** [https://github.com/PetiteCarotte/App_Covoit](https://github.com/PetiteCarotte/App_Covoit)

**Projet développé par :**
- ABDOU Imane
- AITHAMADI Outman
- KASSEMI Mohamed Amine
- WILD Aljoscha
- SAURET Ewenn

---

## Qualité du Projet (Critères d'Audit)

- **Optimisation Algorithmique :** Réduction de la complexité vers une approche optimisée en **O(n²)** avec pré-calcul des données.
- **Éco-conception :** Réduction de **90 % de la charge CPU** (temps de calcul : **33s → 3.5s** pour 2 000 missions).
- **Tests Automatisés :** Tests unitaires et fonctionnels avec **PHPUnit** pour garantir la fiabilité.
- **Sécurité :** Validation stricte des entrées backend, protection contre les injections, gestion des contraintes SQLite pour la CI.
- **CI/CD :** Pipeline automatisé avec **GitHub Actions** à chaque push.

---

## Installation & Déploiement

### Prérequis

- PHP 8.2+
- Composer
- Node.js + NPM
- Git

### Étapes d'installation rapide

```bash
# 1. Cloner le projet
git clone <url-du-projet>
cd <nom-du-projet>

# 2. Installer les dépendances
composer install
npm install
npm run build

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate
```

### 4. Construction de la Base de Données (CRITIQUE)

L'application utilise une base SQLite par défaut. La commande suivante est Obligatoire !! va créer les tables, injecter un compte de test, et surtout importer le référentiel officiel des 36 000 communes de France (nécessaire à l'algorithme) :
⚠️ Sans les coordonnées GPS de ce seeder, l'algorithme ne pourra pas calculer les distances et le site plantera.

Si vous comptez utiliser sqlite comme moteur de base de données, il faut d'abord créer un fichier database.sqlite dans le dossier database.

```bash
php artisan migrate:fresh --seed
```

> **Attention :** L'importation des communes lit un fichier CSV volumineux, cela peut prendre 1 à 2 minutes. Laissez le terminal tourner.

### 5. Lancement de l'application

```bash
php artisan serve
```

Accès local : [http://127.0.0.1:8000/](http://127.0.0.1:8000/)


> **Déploiement en Production (Serveur Sécurisé)**

Conformément aux exigences de sécurité des SI de la Défense, l'application ne doit pas tourner avec des droits d'administrateur globaux en production.

Un script d'initialisation SQL (init_db.sql) est fourni à la racine du projet. Il permet de :

    1. Créer la base de données de production (blabladef).

    2. Créer l'utilisateur technique requis (pool_auto).

    3. Attribuer le principe du moindre privilège à cet utilisateur (uniquement les droits sur cette base).

Commande pour configurer le serveur MySQL/MariaDB :
```bash
mysql -u root -p < init_db.sql
```
Une fois le script exécuté, dé-commentez la section "Production" dans votre fichier .env pour activer la connexion MySQL sécurisée.
---

## Mode Démonstration (Identifiants)

Lors de la commande de seed, un compte administrateur est généré automatiquement pour tester l'application immédiatement :

- **Email :** `admin@blabladef.fr`
- **Mot de passe :** `password123`

---

## Utilisation de l'Algorithme de Regroupement

1. Connectez-vous avec le compte de démonstration. Vous serez redirigé automatiquement vers l'outil central (Algorithme de Regroupement).
2. Importez un fichier de missions (formats acceptés : `.csv`, `.xls`, `.xlsx`).
3. Le système nettoie automatiquement les dates, extrait les codes postaux via Regex et associe les destinations aux communes de la base.
4. Ajustez les sliders interactifs selon vos contraintes logistiques :
   - Rayon de proximité max : jusqu'à 100 km.
   - Marge horaire max : jusqu'à 48 heures d'écart toléré (Aller ET Retour).
5. L'algorithme calcule et propose les équipages optimisés en direct.

---

## Architecture de l'Algorithme

- **Calcul spatial :** Utilisation de la formule de Haversine (distance sphérique) basée sur les coordonnées GPS exactes des communes.
- **Optimisation technique :** Utilisation de `strtotime()` en pré-calcul lors de la mise en tableau, ce qui évite la création massive et coûteuse d'objets `Carbon` à l'intérieur des boucles imbriquées.
- **Logique métier :** Le regroupement exige une compatibilité sur la date d'Aller ET la date de Retour pour garantir que les militaires puissent utiliser le même véhicule de bout en bout de la mission.

---

## Données, Tests et Qualité

L'application supporte des volumes importants (testée avec plus de 2 000 missions).

Pour tester la montée en charge volumétrique en local :

```bash
php artisan db:seed --class=MissionMassiveSeeder
```

Pour lancer la suite de tests complète (Sécurité, Métier, Fonctionnels) :

```bash
php artisan test
```
