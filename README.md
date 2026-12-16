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

## Prévisualisation du catalogue eBay dans MAMP

Ouvrir http://dg.local:8892/admin/catalogue/ebay depuis le Mac. La page est
accessible en local avec `APP_ENV=local`. Configurer `EBAY_SELLER`,
`EBAY_APP_ID`, `EBAY_CERT_ID` et `EBAY_RU_NAME` dans le fichier `.env`.
Le propriétaire sélectionne **Connecter eBay** et autorise le compte vendeur.
L’URL de retour HTTPS associée au RuName doit pointer vers
`/_ebay-oauth/callback` sur la même installation. Le paramètre state est
à usage unique et valable 15 minutes. Ne pas publier de secrets dans l’URL.

Les jetons sont conservés dans `storage/ebay-oauth/`, hors de la racine
publique. PHP et le script CLI doivent pouvoir lire et écrire ce dossier privé.
Avant une lecture, le jeton est renouvelé s’il reste moins de cinq minutes.
Une autorisation révoquée ou expirée nécessite une nouvelle connexion.
L’ancien `EBAY_USER_ACCESS_TOKEN` reste utilisable entre guillemets simples
sans renouvellement tant que la première connexion OAuth n’a pas été faite.
Le formulaire accepte les liens directs aux annonces eBay UK contenant `/itm/`.

La page affiche les données de l’annonce et propose des fiches locales à
vérifier par titre. Le catalogue est consulté en lecture seule. La simulation
CSV utilise le même rapprochement :

```bash
php scripts/preview-ebay-import.php
php scripts/preview-ebay-import.php chemin/vers/export-ebay.csv
```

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

## Préproduction et mise en ligne

- Configurer le vhost HTTP pour rediriger vers HTTPS et le vhost HTTPS pour
  servir uniquement `public/`. Conserver `.env`, `vendor/`, `database/`
  et `storage/admin-backups/` hors du dossier public.
- Utiliser une base dédiée avec les migrations appliquées et des données de test.
  Définir `APP_ENV=staging` et `APP_URL=https://<hôte-de-préproduction>`.
  Configurer la clé Stripe de test et le secret du webhook Stripe de test qui
  cible `/webhooks/stripe` sur cet hôte. Le secret fourni par Stripe CLI pour
  MAMP correspond à un autre point de livraison.
- Exécuter `php scripts/check-deployment.php staging` sur l’hôte. Vérifier
  ensuite dans Chrome la redirection HTTPS, les refus d’accès aux fichiers
  privés et une commande test avec livraison du webhook. Vérifier le total,
  le panier vidé et le traitement unique de la confirmation et du stock.
- Lors de la bascule, utiliser `APP_ENV=production`, l’URL publique HTTPS et
  les clés Stripe live de la boutique. Exécuter
  `php scripts/check-deployment.php production`. L’admin MAMP n’est exposé
  que lorsque `APP_ENV=local` et que la requête est locale.

### Traductions, stock fournisseur et rappels de panier

- Traductions produit : configurez `DEEPL_API_KEY` côté serveur. Dans une fiche produit, le bouton DeepL propose le titre et la description en français. Relisez puis enregistrez la fiche.
- Stock fournisseur : dans **Catalogue → Stock fournisseur**, importez un CSV avec les colonnes `variant_id,stock`. Les références figurent sous le formulaire. Le fichier indique la quantité totale vendable par variante. Vérifiez le tableau avant d’appliquer.
- Rappels : appliquez la migration `0020_cart_reminders.sql`. Les clients connectés peuvent demander un rappel par e-mail dans le panier. Le rappel utilise la langue de la demande et devient éligible après 24 h. Le script `php scripts/send-cart-reminders.php` liste les rappels éligibles en simulation. En production, programmez `php scripts/send-cart-reminders.php --send` chaque heure avec Brevo configuré. Le script tente chaque rappel une seule fois pour éviter les doublons en cas de réponse ambiguë du prestataire.

### Sécurité et sauvegarde

- Appliquez les migrations `0021_checkout_attempts.sql` et `0022_admin_totp.sql` avant la première requête. À la prochaine connexion admin, ajoutez la clé affichée à une application TOTP et validez un code. Les anciennes sessions admin doivent se reconnecter. En cas de perte de l’authentificateur, la réinitialisation relève d’un opérateur de confiance ayant accès à la base. Il doit vérifier l’identité du titulaire avant de révoquer ses sessions et de réinitialiser son inscription TOTP.
- Les paiements utilisent une tentative enregistrée côté serveur. Si Stripe ne confirme pas la création de la session, une relance réutilise la même tentative et les mêmes paramètres pendant la fenêtre d’idempotence. Une tentative ambiguë plus ancienne nécessite une vérification dans Stripe.
- Pour sauvegarder la base et les images, programmez `php scripts/backup-store.php /dossier/prive` sur l’hébergement. Le dossier doit exister, être en mode `0700` et rester hors du dossier public. Sur un serveur sans MAMP, indiquez les chemins des binaires avec `DG_MYSQLDUMP_BIN` et `DG_MYSQL_BIN`. Exécutez périodiquement la version `--verify` avec un compte habilité à créer une base isolée. Conservez une copie chiffrée hors du serveur, ainsi que la configuration et les secrets de déploiement via leur gestionnaire habituel.

Pour compléter un rapport d’annonces eBay dépourvu de photos ou de descriptions, utilisez `php scripts/enrich-ebay-preview.php --limit=10 export.csv`. Le script regroupe les lignes par annonce et affiche les rapprochements avec D&G. Après avoir connecté eBay, ajoutez `--fetch` pour prévisualiser les détails retournés par eBay. Augmentez `--offset` avec la valeur `next_offset` pour passer au lot suivant. Placez les options avant le chemin du fichier. La commande ne publie aucune fiche.

Les statistiques par pays utilisent le pays de livraison enregistré pour les commandes. Pour les pages vues, avis et questions, le serveur frontal peut renseigner `DG_VISITOR_COUNTRY` avec un code ISO à deux lettres via une variable serveur de confiance. En l’absence de cette donnée, les événements sont comptés sous « Pays inconnu ». Cette agrégation conserve le jour, le pays et le compteur, sans adresse IP dans sa table.

### Intégrations marchandes

Dans **Administration → Réglages**, le propriétaire peut remplacer les identifiants
Stripe, UltraMsg, Telegram et Backblaze B2. Le serveur lit ces valeurs chiffrées avant
les valeurs de son environnement. Initialisez `DG_INTEGRATION_MASTER_KEY` avec
`php -r 'echo base64_encode(random_bytes(32)), PHP_EOL;'` et conservez la même clé
séparément des archives pour pouvoir relire la configuration après restauration.

Terminez les sessions Stripe en cours avant de changer de compte, puis configurez
le webhook du nouveau compte sur `/webhooks/stripe`. Le nouveau compte ne peut pas
relire ou rembourser les paiements de l’ancien. PayPal utilise l’activation du compte
Stripe marchand. Telegram envoie le numéro, le total et le lien admin dès la validation
du paiement. L’envoi échoué est journalisé sans annuler la commande.

Pour copier une archive complète sur un bucket Backblaze privé, utilisez
`php scripts/backup-store.php /dossier/prive --verify --b2`. La planification peut
lancer cette même commande. L’archive locale est conservée en cas d’échec du transfert.
