# Design : Refonte "The Grace Collections" en e-commerce MVC PHP natif

## Intention et pourquoi

Le client exploite actuellement sa boutique sur Shopify (thegracecollectionsbydg.co.uk),
mais trouve le résultat visuellement insatisfaisant et paie un abonnement récurrent
(~25£/mois) pour une plateforme qu'il ne contrôle pas. L'objectif est de reconstruire
un site e-commerce complet, propriétaire, en PHP natif en architecture MVC, hébergé
indépendamment de Shopify, en réutilisant uniquement le logo et la palette de couleurs
de la marque actuelle. Le design visuel (HTML/CSS) provient du template acheté
"Handix" (html.awaikenthemes.com/handix), dont les assets sont déjà présents dans
le dossier du projet (`dg/css`, `dg/js`, `dg/images`, `dg/webfonts`).

## Objectifs (v1 — périmètre de cette itération)

- Boutique en ligne complète et fonctionnelle, couvrant toutes les pages du
  template Handix : accueil, catalogue avec filtres/tri, fiche produit (variantes,
  galerie, avis), panier, checkout, confirmation de commande, compte client
  (connexion/inscription, tableau de bord, commandes, adresses, wishlist), blog,
  pages de contenu (à propos, FAQ, témoignages, contact) et pages légales
  (confidentialité, CGV, livraison, retours), page 404.
- Paiement en ligne réel via Stripe Checkout.
- Sécurité posée comme fondation dès le départ (voir section dédiée), pas ajoutée
  après coup.
- URLs propres, aucune extension ni technologie visible (`.php` jamais exposé,
  aucun en-tête ou message d'erreur ne doit révéler la stack).
- Palette de marque appliquée sur le template Handix : vert `#009e5b`,
  brun/accent `#624c3f`, doré `#fad46f`, police Inter, logo de la marque.

## Non-objectifs (v1)

- Back-office admin : le client a déjà une maquette/design pour l'admin, mais on
  la traite dans une itération séparée, après que la boutique front soit complète.
  En attendant, la gestion des données se fait directement en base (phpMyAdmin).
- Multi-langue / multi-devise (GBP uniquement pour l'instant).
- Application mobile native.

## Anti-objectifs

Le projet serait un échec même "si ça marche techniquement" si :
- la techno/stack est visible (URLs en `.php`, messages d'erreur PHP, en-têtes
  serveur par défaut) ;
- une faille d'injection SQL, XSS ou CSRF subsiste sur un formulaire quelconque
  (login, inscription, checkout, avis, contact) ;
- des données de carte bancaire transitent ou sont stockées sur notre propre
  serveur ;
- le site recrée une dépendance à un service tiers payant équivalente à Shopify.

## Contraintes

- Environnement de développement : MAMP (PHP/MySQL), cible de déploiement :
  hébergement mutualisé classique.
- Le template visuel (Handix) est déjà en place sous forme d'assets statiques
  dans `dg/`. Les pages HTML du template seront fournies une par une par
  l'utilisateur ; chacune sera découpée en vues MVC réutilisables.
- Pas de framework (Laravel/Symfony) — décision actée : voir section Approches.
- Paiement : Stripe Checkout (page de paiement hébergée par Stripe) — décision
  actée.

## Approches retenues (décidées en amont avec le client)

1. **Architecture : MVC PHP natif**, sans framework. Composer utilisé uniquement
   pour l'autoload PSR-4 et la librairie officielle `stripe/stripe-php`.
   Raison : contrôle total du code ("propre à nous"), portabilité sur
   hébergement mutualisé basique sans outillage particulier, surface
   d'exposition de la stack minimale et entièrement maîtrisée.
   *(Alternative écartée : framework complet type Laravel — plus rapide à
   développer mais plus lourd, moins "propre au client", exigences serveur
   plus spécifiques.)*
2. **Paiement : Stripe Checkout hébergé.**
   Raison : aucune donnée carte ne transite par notre serveur, mise en place
   rapide, sécurité déléguée à Stripe par défaut.
   *(Alternative écartée pour la v1 : formulaire Stripe Elements intégré au
   design — plus de travail et de responsabilité sécurité pour un gain
   cosmétique marginal ; pourra être reconsidéré plus tard.)*

## Architecture

### Arborescence

```
/dg
  /public                  <- DocumentRoot Apache (seul dossier exposé)
    index.php               <- front controller unique
    .htaccess                <- rewrite vers index.php, URLs propres
    /assets                  <- css/js/images/webfonts (déplacés depuis dg/)
  /app
    /Controllers
    /Models
    /Views
      /layouts               <- header.php, footer.php, mega-menu.php
      /pages                 <- home, shop, product, cart, checkout,
                                 account/*, blog/*, static/*
    /Core                    <- Router, Request, Response, Database (PDO),
                                 Session, Csrf, Auth, View
    /Services                <- CartService, OrderService, StripeService,
                                 MailService
  /config
    config.php                <- lecture de variables d'environnement
  /database
    schema.sql
  /vendor                    <- composer autoload + stripe/stripe-php
  composer.json
  .env                       <- hors du DocumentRoot, jamais accessible par URL
```

Point de sécurité central : Apache (MAMP) pointe son DocumentRoot sur
`/public` uniquement. Le code métier, la configuration et les secrets
(`.env`, clés Stripe, identifiants DB) sont physiquement hors d'atteinte par
URL, même en cas de mauvaise configuration de type listing de dossier.

### Routing et URLs

Front controller unique + routeur maison (table de routes avec motifs),
aucune extension de fichier jamais visible côté client :

- `/` — accueil
- `/boutique`, `/boutique/{categorie}` — catalogue, filtres/tri en query string
- `/produit/{slug}` — fiche produit
- `/panier`
- `/commande`, `/commande/confirmation` — checkout, retour Stripe
- `/compte/connexion`, `/compte/inscription`, `/compte/mot-de-passe-oublie`
- `/compte`, `/compte/commandes`, `/compte/adresses`, `/compte/liste-envies`
- `/blog`, `/blog/{slug}`
- `/a-propos`, `/contact`, `/faq`, `/temoignages`
- `/confidentialite`, `/cgv`, `/livraison`, `/retours`
- route 404 personnalisée (jamais la page d'erreur par défaut d'Apache/PHP)

### Base de données (tables principales, v1)

`users`, `addresses`, `categories`, `products`, `product_images`,
`product_variants`, `carts` / `cart_items`, `orders`, `order_items`,
`order_status_history`, `coupons`, `reviews`, `wishlists`, `blog_posts`,
`contact_messages`.

Le détail exact des colonnes sera affiné page par page, au fur et à mesure
que les pages HTML du template sont fournies et découpées (ex. : les options
de variantes visibles sur `product-single.html` — "Finition", "Taille" —
dictent la forme de `product_variants`).

### Sécurité (fondations posées dès le départ, pas en correctif)

- Accès base de données exclusivement via PDO et requêtes préparées
  (aucune concaténation de SQL).
- Échappement systématique en sortie (`htmlspecialchars`) dans toutes les vues.
- Jeton CSRF sur chaque formulaire (connexion, inscription, avis, contact,
  checkout, newsletter si conservée).
- Mots de passe hashés avec `password_hash()` / vérifiés avec
  `password_verify()`.
- Sessions : régénération de l'identifiant à la connexion, cookies
  `HttpOnly`, `Secure`, `SameSite=Lax`.
- Validation stricte de toutes les entrées utilisateur (listes blanches).
- Limitation du nombre de tentatives de connexion (anti brute-force).
- En-têtes de sécurité : CSP, `X-Frame-Options`, `X-Content-Type-Options`.
- `expose_php` désactivé, en-tête `Server` masqué, pages d'erreur
  personnalisées (jamais de stack trace PHP affichée).
- Aucune donnée de carte bancaire ne transite par notre serveur (Stripe
  Checkout).

## Décisions client (suite à la relecture du design)

- **Achat invité autorisé** : pas d'obligation de créer un compte pour commander.
  Le panier doit donc fonctionner aussi bien côté session anonyme que côté
  utilisateur connecté (fusion du panier si le visiteur se connecte en cours
  de parcours).
- **Prix affichés TTC** (TVA incluse) — pas de ligne de TVA séparée à calculer
  côté Stripe Checkout, les prix produits sont déjà taxes incluses.
- **Avis clients modérés** : un avis soumis n'apparaît pas publiquement avant
  validation. En l'absence d'admin en v1, la validation se fait directement
  en base (`reviews.status = 'pending' | 'approved'`) via phpMyAdmin.
- **Envoi d'emails : Brevo** (SMTP ou API), identifiants déjà disponibles côté
  client (projet "atelier"), à fournir au moment de l'implémentation du
  `MailService` — stockés uniquement en variables d'environnement (`.env`),
  jamais en dur dans le code ni commités.
- **Nom de domaine** : `thegracecollectionsbydg.co.uk` est actuellement gelé
  chez Shopify (DNS Google Domains + CNAME vers `shops.myshopify.com`). Le
  client a accès au compte Shopify mais la migration du domaine (ou le simple
  repointage DNS vers le nouvel hébergement) se fera **plus tard**, une fois
  le site prêt — hors scope de cette itération.
- **Hébergement cible** : pas encore choisi. Hypothèse par défaut retenue :
  hébergement mutualisé standard type cPanel (Apache, `.htaccess` autorisé,
  HTTPS disponible, PHP 8+, Composer utilisable en SSH ou via un installeur).
  À confirmer/ajuster quand l'hébergeur sera choisi.

## Ce qui reste ouvert à l'implémentation

- Les colonnes exactes de chaque table, affinées page par page selon le HTML
  fourni.
- Les données réelles de catalogue (données de test au départ).
- Le contenu précis des emails transactionnels (confirmation de commande,
  réinitialisation de mot de passe).
- L'ordre d'implémentation proposé : layout commun (header/footer/mega-menu)
  → accueil → catalogue → fiche produit → panier → compte client →
  checkout/Stripe → pages de contenu statique/blog.

## Processus de travail convenu avec le client

- Le client fournit le HTML de chaque page Handix une par une.
- Chaque page est découpée en vue(s) MVC, avec le contenu dynamique extrait
  vers la base de données.
- La palette de marque (vert/brun/doré) et le logo sont appliqués par-dessus
  le CSS du template Handix — pas de refonte visuelle complète en v1.
- Le back-office admin (maquette déjà fournie par le client) est traité dans
  une itération ultérieure, une fois la boutique front terminée.
