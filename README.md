# The Grace Collections by D&G

E-commerce complet en **PHP MVC natif** (sans framework), construit pour remplacer la boutique Shopify de [thegracecollectionsbydg.co.uk](https://thegracecollectionsbydg.co.uk/). Design repris pixel pour pixel du template [Handix](https://html.awaikenthemes.com/handix/), aux couleurs de la marque.

## Stack technique

- **PHP 8.1+** natif, architecture MVC maison (aucun framework)
- **MySQL** (PDO, requêtes préparées)
- **Stripe Checkout** (paiement hébergé) + webhook de confirmation
- **Brevo** pour l'envoi d'emails transactionnels
- Front controller unique (`public/index.php`) + routeur maison — aucune extension de fichier ni techno exposée dans les URLs
- Tests : **PHPUnit 10**

## Sécurité

- Racine web verrouillée sur `public/` — `.env`, `app/`, `config/` ne sont jamais servables
- CSRF sur tous les formulaires (`App\Core\Csrf`)
- Sessions durcies, régénération d'ID à la connexion/inscription
- Anti brute-force sur la connexion (verrou après 5 échecs / 15 min)
- Protection anti-open-redirect sur le paramètre `return_to`
- Mots de passe hashés (`password_hash`/`PASSWORD_DEFAULT`)
- Stock décrémenté de façon atomique (transaction + verrou) à la confirmation du paiement

## Installation locale (MAMP)

1. Cloner le dépôt et installer les dépendances :
   ```bash
   composer install
   ```
2. Copier le fichier d'environnement et renseigner les valeurs :
   ```bash
   cp .env.example .env
   ```
3. Créer les bases de données et charger le schéma :
   ```bash
   mysql -u root -p -e "CREATE DATABASE grace_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p -e "CREATE DATABASE grace_db_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p grace_db < database/schema.sql
   mysql -u root -p grace_db_test < database/schema.sql
   ```
4. Configurer un vhost MAMP pointant sur `public/` comme `DocumentRoot` (ne jamais servir la racine du projet directement).

## Tests

```bash
vendor/bin/phpunit
```

## Structure

```
app/
  Core/        Routeur, Request/Response, Auth, CSRF, Session, DB, Vue
  Models/      Accès aux données (PDO, requêtes préparées)
  Services/    Logique métier (panier, commande, Stripe, emails)
  Views/       Vues PHP (layouts partagés + pages)
  routes.php   Déclaration des routes
public/        Racine web (seul dossier exposé) + assets statiques
database/      Schéma SQL
tests/         Suite PHPUnit
docs/          Document de design et plan d'implémentation
```

## État d'avancement

Le moteur (routage, sécurité, panier invité/connecté, commande, paiement Stripe + webhook, avis clients modérés, emails Brevo) est en place et testé. Les pages visuelles du site sont converties une à une depuis le template Handix, au fur et à mesure.

**Reste à faire :**
- Back-office administrateur
- Branchement du catalogue/filtres sur les vraies données produits (actuellement contenu statique sur certaines pages en attente de connexion)
- Migration DNS du domaine hors de Shopify
