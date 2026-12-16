<?php

declare(strict_types=1);

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

final class AdminHelpGuide
{
    public static function pdf(): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultPaperSize', 'A4');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(self::html(), 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    private static function html(): string
    {
        $logo = self::logoDataUri();
        $date = (new \DateTimeImmutable('now', new \DateTimeZone('Europe/London')))->format('d/m/Y');

        $toc = '';
        $reference = '';
        $number = 1;
        foreach (self::referenceSections() as $section) {
            $toc .= '<li><span class="toc-number">' . $number . '</span><span>' . htmlspecialchars($section['title']) . '</span></li>';
            $reference .= '<section class="chapter"><h2><span class="chapter-number">' . $number . '</span>' . htmlspecialchars($section['title']) . '</h2>';
            foreach ($section['items'] as $item) {
                $reference .= '<div class="item"><h3>' . htmlspecialchars($item['title']) . '</h3><p>' . $item['body'] . '</p></div>';
            }
            $reference .= '</section>';
            $number++;
        }

        $walkthroughs = '';
        foreach (self::walkthroughs() as $index => $walk) {
            $walkthroughs .= '<section class="walkthrough">';
            $walkthroughs .= '<h2><span class="chapter-number walkthrough-number">' . ($index + 1) . '</span>' . htmlspecialchars($walk['title']) . '</h2>';
            if (isset($walk['intro'])) {
                $walkthroughs .= '<p class="walkthrough-intro">' . $walk['intro'] . '</p>';
            }
            $walkthroughs .= '<ol class="steps">';
            foreach ($walk['steps'] as $stepIndex => $step) {
                $walkthroughs .= '<li><span class="step-number">' . ($stepIndex + 1) . '</span>' . $step . '</li>';
            }
            $walkthroughs .= '</ol>';
            if (isset($walk['screenshot'])) {
                $image = self::screenshotDataUri($walk['screenshot']);
                if ($image !== '') {
                    $walkthroughs .= '<img class="screenshot" src="' . $image . '" alt="">';
                }
            }
            $walkthroughs .= '</section>';
        }

        $faq = '';
        foreach (self::faq() as $entry) {
            $faq .= '<div class="faq-item"><p class="faq-q"><i>Q.</i> ' . htmlspecialchars($entry['q']) . '</p><p class="faq-a"><i>R.</i> ' . $entry['a'] . '</p></div>';
        }

        return '<!doctype html><html><head><meta charset="utf-8"><style>' . self::css() . '</style></head><body>'
            . '<div class="cover">'
            . '<img class="cover-logo" src="' . $logo . '" alt="">'
            . '<h1>Guide d\'administration</h1>'
            . '<p class="cover-subtitle">The Grace Collections by D&amp;G</p>'
            . '<p class="cover-date">Mis à jour le ' . $date . '</p>'
            . '</div>'
            . '<div class="toc"><h2>Sommaire</h2>'
            . '<p class="toc-group-label">Partie 1 — Parcours pas à pas</p>'
            . '<ol class="toc-walk">' . self::walkthroughsTocItems() . '</ol>'
            . '<p class="toc-group-label">Partie 2 — Référence des sections</p>'
            . '<ol>' . $toc . '</ol>'
            . '<p class="toc-group-label">Partie 3 — Questions fréquentes</p>'
            . '</div>'
            . '<div class="part-divider"><span>Partie 1</span><h1>Parcours pas à pas</h1></div>'
            . $walkthroughs
            . '<div class="part-divider"><span>Partie 2</span><h1>Référence des sections</h1></div>'
            . $reference
            . '<div class="part-divider"><span>Partie 3</span><h1>Questions fréquentes</h1></div>'
            . '<section class="chapter faq-section">' . $faq . '</section>'
            . '<div class="footer-note"><p>Document interne — The Grace Collections by D&amp;G. Généré automatiquement depuis l\'administration du site.</p></div>'
            . '</body></html>';
    }

    private static function walkthroughsTocItems(): string
    {
        $out = '';
        foreach (self::walkthroughs() as $index => $walk) {
            $out .= '<li><span class="toc-number">' . ($index + 1) . '</span><span>' . htmlspecialchars($walk['title']) . '</span></li>';
        }
        return $out;
    }

    private static function logoDataUri(): string
    {
        $path = dirname(__DIR__, 2) . '/public/assets/images/logo-dg.png';
        if (!is_file($path)) {
            return '';
        }

        return 'data:image/png;base64,' . base64_encode((string) file_get_contents($path));
    }

    private static function screenshotDataUri(string $filename): string
    {
        $path = dirname(__DIR__, 2) . '/storage/admin-guide-screenshots/' . $filename;
        if (!is_file($path)) {
            return '';
        }

        return 'data:image/png;base64,' . base64_encode((string) file_get_contents($path));
    }

    /**
     * @return array<int, array{title: string, intro?: string, steps: array<int, string>, screenshot?: string}>
     */
    private static function walkthroughs(): array
    {
        return [
            [
                'title' => 'Traiter une commande, de la réception à la livraison',
                'intro' => 'Une commande passe par trois étapes visibles dans son suivi : <strong>en préparation</strong>, <strong>expédiée</strong>, puis <strong>livrée</strong>.',
                'steps' => [
                    'Ouvrez <strong>Ventes » Commandes</strong> dans le menu de gauche. La liste affiche les articles commandés, la date, le statut et le total de chaque commande.',
                    'Cliquez sur une commande pour ouvrir sa fiche détaillée : articles, client, adresse de livraison et suivi.',
                    'Une fois le colis préparé, renseignez le <strong>transporteur</strong> et le <strong>numéro de suivi</strong> dans le bloc « Expédition », puis cliquez sur <strong>Marquer comme expédiée</strong>.',
                    'Quand le colis est arrivé chez le client, cochez <strong>Le colis a été reçu</strong> puis cliquez sur <strong>Confirmer la livraison</strong>. Une carte verte « Livraison confirmée » apparaît alors sur la fiche.',
                    'Si un remboursement est nécessaire, utilisez le bloc <strong>Remboursement Stripe</strong> sur la même page : le montant est prérempli avec le total de la commande.',
                ],
                'screenshot' => 'order-detail.png',
            ],
            [
                'title' => 'Créer ou modifier une fiche produit',
                'steps' => [
                    'Ouvrez <strong>Catalogue » Produits</strong>. Utilisez la barre de recherche ou le filtre par catégorie pour retrouver un produit existant, ou cliquez sur <strong>Ajouter un produit</strong> pour en créer un nouveau.',
                    'Renseignez le nom et la description en anglais (langue principale du site) et, si disponible, leur traduction en français.',
                    'Choisissez la <strong>catégorie</strong> et indiquez le <strong>prix normal</strong> en livres sterling (£).',
                    'Ajoutez les photos du produit et, si besoin, des variantes (couleur, taille…) avec leur propre niveau de stock.',
                    'Cliquez sur <strong>Enregistrer</strong>. Le produit est immédiatement visible sur la boutique si son stock total est supérieur à zéro.',
                ],
                'screenshot' => 'product-edit.png',
            ],
            [
                'title' => 'Mettre un produit en promotion',
                'steps' => [
                    'Ouvrez <strong>Ventes » Soldes et campagnes</strong>. La liste affiche tous les produits avec leur prix normal et, le cas échéant, leur prix soldé.',
                    'Repérez le produit à mettre en promotion et cliquez sur <strong>Ajouter une remise</strong>.',
                    'Indiquez le pourcentage ou le montant de la réduction, et si besoin une date de début et de fin — la promotion s\'affichera alors avec un compte à rebours sur le site.',
                    'Pour retirer une remise, revenez sur cette page et retirez-la depuis la même ligne de produit.',
                ],
                'screenshot' => 'sales.png',
            ],
            [
                'title' => 'Modifier les coordonnées, la livraison ou les intégrations de la boutique',
                'steps' => [
                    'Ouvrez <strong>Gestion » Réglages</strong>. Deux onglets sont disponibles : <strong>Boutique</strong> (coordonnées, retours, livraison, visuels) et <strong>Intégrations</strong> (Telegram, WhatsApp, Backblaze, Stripe).',
                    'Modifiez les champs souhaités — par exemple le tarif de livraison standard (en pence) ou le délai de retour (en jours).',
                    'Cliquez sur <strong>Enregistrer les réglages</strong> en bas de la page. Les changements sont immédiatement appliqués sur le site public.',
                    'Dans l\'onglet Intégrations, le guide intégré explique comment connecter le bot Telegram pour recevoir une alerte à chaque nouvelle commande payée.',
                ],
                'screenshot' => 'settings.png',
            ],
            [
                'title' => 'Créer une sauvegarde de la base de données',
                'steps' => [
                    'Ouvrez <strong>Gestion » Sauvegardes</strong>.',
                    'Cliquez sur <strong>Sauvegarde locale</strong> pour créer une archive SQL stockée sur le serveur, ou sur <strong>Sauvegarder sur Backblaze</strong> pour en garder aussi une copie à distance (si configuré dans les réglages).',
                    'Chaque archive affiche sa date de création, sa taille, et deux actions : <strong>Télécharger</strong> le fichier SQL, ou <strong>Restaurer dans une copie</strong> pour l\'importer dans une base de contrôle séparée, sans jamais toucher à la boutique en ligne.',
                ],
                'screenshot' => 'backups.png',
            ],
            [
                'title' => 'Ajouter un membre de l\'équipe à l\'administration',
                'steps' => [
                    'Ouvrez <strong>Gestion » Utilisateurs</strong> (accessible uniquement au rôle Propriétaire).',
                    'Cliquez sur <strong>Créer un utilisateur</strong> et renseignez son nom, son email et un mot de passe provisoire.',
                    'Choisissez son rôle : <strong>Équipe boutique</strong> (accès large sauf réglages), <strong>Catalogue</strong> (produits et stock uniquement) ou <strong>Commandes</strong> (commandes et expéditions uniquement).',
                    'La page affiche aussi la dernière connexion et le dernier accès de chaque membre, à l\'heure de Londres.',
                ],
                'screenshot' => 'users.png',
            ],
        ];
    }

    /**
     * @return array<int, array{q: string, a: string}>
     */
    private static function faq(): array
    {
        return [
            [
                'q' => 'Un client dit ne pas avoir reçu son email de confirmation de commande.',
                'a' => 'Demandez-lui de vérifier ses courriers indésirables (spam). Vérifiez aussi dans <strong>Réglages » Intégrations</strong> que la clé Brevo est toujours valide : c\'est ce service qui envoie tous les emails du site (confirmation de commande, bienvenue, réinitialisation de mot de passe).',
            ],
            [
                'q' => 'J\'ai oublié mon mot de passe d\'administration, comment le réinitialiser ?',
                'a' => 'Il n\'existe pas de formulaire public « mot de passe oublié » pour l\'administration, par sécurité. Un autre compte au rôle <strong>Propriétaire</strong> doit se connecter et créer un nouveau mot de passe depuis <strong>Gestion » Utilisateurs</strong>, ou modifier directement le mot de passe depuis <strong>Mon profil</strong> une fois reconnecté.',
            ],
            [
                'q' => 'Le bot Telegram n\'envoie plus de notification de commande.',
                'a' => 'Ouvrez <strong>Réglages » Intégrations</strong> et vérifiez que le jeton du bot et le Chat ID sont toujours renseignés. Le bouton <strong>Envoyer un test Telegram</strong> permet de vérifier immédiatement si la connexion fonctionne.',
            ],
            [
                'q' => 'Un produit affiche « rupture de stock » alors qu\'il en reste.',
                'a' => 'Le stock est géré par variante (couleur, taille…), pas uniquement au niveau du produit. Ouvrez la fiche du produit dans <strong>Catalogue » Produits</strong> et vérifiez le stock de chaque variante individuellement : une seule variante à 0 peut apparaître comme épuisée alors que d\'autres sont encore disponibles.',
            ],
            [
                'q' => 'Comment rembourser un client ?',
                'a' => 'Ouvrez la fiche de la commande concernée (<strong>Ventes » Commandes</strong>), puis utilisez le bloc <strong>Remboursement Stripe</strong> : le montant total est prérempli, et vous pouvez le modifier pour un remboursement partiel avant de confirmer.',
            ],
            [
                'q' => 'J\'ai supprimé ou modifié quelque chose par erreur dans la base de données.',
                'a' => 'Si une sauvegarde récente existe (<strong>Gestion » Sauvegardes</strong>), utilisez <strong>Restaurer dans une copie</strong> pour l\'examiner sans danger dans une base séparée avant de décider de la suite. La boutique en ligne n\'est jamais modifiée par cette opération.',
            ],
            [
                'q' => 'Un membre de l\'équipe ne voit pas certaines pages de l\'administration.',
                'a' => 'C\'est normal : l\'accès dépend du rôle attribué (Équipe boutique, Catalogue ou Commandes). Seul le rôle <strong>Propriétaire</strong> voit l\'intégralité des sections, y compris Réglages, Utilisateurs et Sauvegardes.',
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, items: array<int, array{title: string, body: string}>}>
     */
    private static function referenceSections(): array
    {
        return [
            [
                'title' => 'Tableau de bord',
                'items' => [
                    ['title' => 'Vue générale', 'body' => 'La page d\'accueil de l\'administration (<strong>/admin</strong>) résume le chiffre d\'affaires, les commandes récentes, les alertes de stock et les avis en attente de modération.'],
                    ['title' => 'Notifications', 'body' => 'La cloche en haut de l\'écran signale les commandes à expédier, les avis à modérer et les stocks faibles, filtrés selon votre rôle.'],
                ],
            ],
            [
                'title' => 'Ventes',
                'items' => [
                    ['title' => 'Commandes', 'body' => 'La page <strong>Commandes</strong> liste toutes les commandes payées. Chaque fiche permet de renseigner le transporteur et le numéro de suivi, de marquer une commande comme expédiée puis livrée, et de déclencher un remboursement Stripe si nécessaire.'],
                    ['title' => 'Soldes et campagnes', 'body' => 'Permet de créer des remises en pourcentage ou en montant fixe sur un ou plusieurs produits, avec une date de début et de fin optionnelle affichée sous forme de compte à rebours sur le site.'],
                ],
            ],
            [
                'title' => 'Catalogue',
                'items' => [
                    ['title' => 'Produits', 'body' => 'Création, modification et suppression des fiches produit : nom, description, prix, images, variantes (couleur, taille…) et niveaux de stock par variante.'],
                    ['title' => 'Arrivages', 'body' => 'Suivi des réassorts de stock attendus, avec quantité et date prévue, pour anticiper les ruptures.'],
                    ['title' => 'Stock fournisseur', 'body' => 'Synchronisation des niveaux de stock avec les fichiers fournis par les fournisseurs, afin de garder le site à jour automatiquement.'],
                    ['title' => 'Importer une annonce eBay', 'body' => 'Récupère une annonce eBay existante (titre, description, prix, photos) pour créer rapidement une fiche produit sur le site.'],
                    ['title' => 'Importer un CSV eBay', 'body' => 'Traite un export CSV complet des annonces eBay actives pour créer plusieurs produits en une seule fois.'],
                ],
            ],
            [
                'title' => 'Site boutique',
                'items' => [
                    ['title' => 'Accueil', 'body' => 'Permet de modifier les contenus mis en avant sur la page d\'accueil du site (bannières, catégories en vedette, articles de blog récents).'],
                    ['title' => 'À propos', 'body' => 'Modification du texte et des visuels de la page « À propos » présentée aux clients.'],
                    ['title' => 'Navigation', 'body' => 'Gestion des liens du menu principal et du pied de page du site, dans les deux langues (français et anglais).'],
                    ['title' => 'Contenus du site', 'body' => 'Centralise les textes modifiables du site (FAQ, politiques, pages légales) sans avoir à toucher au code.'],
                ],
            ],
            [
                'title' => 'Gestion',
                'items' => [
                    ['title' => 'Réglages', 'body' => 'Coordonnées de la boutique (téléphone, email, adresse), tarif de livraison, délai de retour, intégrations (Telegram, WhatsApp, Backblaze, Stripe) et sécurité de l\'administration (mot de passe, double authentification).'],
                    ['title' => 'Utilisateurs', 'body' => 'Création des comptes d\'accès à l\'administration et attribution d\'un rôle : Propriétaire (accès complet), Équipe boutique, Catalogue, ou Commandes.'],
                    ['title' => 'Sauvegardes', 'body' => 'Création d\'archives SQL de la base de données, en local ou copiées sur Backblaze, et restauration dans une base de contrôle séparée en cas de besoin.'],
                ],
            ],
            [
                'title' => 'Rôles et permissions',
                'items' => [
                    ['title' => 'Propriétaire', 'body' => 'Accès complet à toutes les sections de l\'administration, y compris les réglages, les utilisateurs et les sauvegardes.'],
                    ['title' => 'Équipe boutique', 'body' => 'Accès au tableau de bord, aux commandes, aux produits, au stock et aux promotions — sans accès aux réglages ni aux utilisateurs.'],
                    ['title' => 'Catalogue', 'body' => 'Accès limité aux produits, au stock, aux arrivages, aux importations et aux promotions.'],
                    ['title' => 'Commandes', 'body' => 'Accès limité à la consultation des commandes et à la gestion des expéditions.'],
                ],
            ],
            [
                'title' => 'Mon profil',
                'items' => [
                    ['title' => 'Informations personnelles', 'body' => 'Modification du nom, de l\'adresse email et de la photo de profil affichés dans l\'administration.'],
                    ['title' => 'Sécurité', 'body' => 'Changement de mot de passe (toujours confirmé par le mot de passe actuel) et historique des 10 dernières connexions réussies, affiché à l\'heure de Londres.'],
                ],
            ],
        ];
    }

    private static function css(): string
    {
        return '
            @page { margin: 26mm 20mm; }
            body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; color: #2E2A26; font-size: 11px; line-height: 1.55; }
            .cover { text-align: center; padding-top: 65mm; page-break-after: always; }
            .cover-logo { width: 110px; height: 110px; margin-bottom: 18px; }
            .cover h1 { font-size: 30px; color: #7A6350; margin: 0 0 8px; }
            .cover-subtitle { font-size: 16px; color: #C8A463; font-weight: bold; margin: 0 0 40px; letter-spacing: 0.5px; }
            .cover-date { font-size: 11px; color: #6f5c50; }
            .toc { page-break-after: always; }
            .toc h2 { color: #7A6350; font-size: 18px; border-bottom: 2px solid #C8A463; padding-bottom: 8px; }
            .toc-group-label { margin: 18px 0 4px; font-size: 11px; font-weight: bold; color: #A3B08C; text-transform: uppercase; letter-spacing: 0.5px; }
            .toc ol, .toc-walk { list-style: none; padding: 0; margin-top: 10px; }
            .toc li { display: flex; align-items: center; gap: 10px; padding: 6px 0; border-bottom: 1px solid #EFE6D6; font-size: 12px; }
            .toc-number { display: inline-block; width: 22px; height: 22px; border-radius: 50%; background: #C8A463; color: #fff; text-align: center; line-height: 22px; font-size: 11px; font-weight: bold; flex: none; }
            .part-divider { page-break-before: always; page-break-inside: avoid; text-align: center; padding: 30mm 0 16mm; }
            .part-divider span { display: block; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; color: #C8A463; font-weight: bold; margin-bottom: 8px; }
            .part-divider h1 { font-size: 26px; color: #7A6350; margin: 0; }
            .walkthrough { page-break-inside: avoid; margin-bottom: 20px; }
            .walkthrough h2 { font-size: 15px; color: #7A6350; border-bottom: 2px solid #EFE6D6; padding-bottom: 6px; margin: 0 0 10px; }
            .walkthrough-number { background: #A3B08C; }
            .walkthrough-intro { margin: 0 0 10px; color: #6f5c50; }
            .steps { margin: 0 0 12px; padding-left: 0; list-style: none; }
            .steps li { position: relative; padding: 6px 0 6px 28px; border-bottom: 1px solid #F4F0E8; }
            .step-number { position: absolute; left: 0; top: 6px; width: 18px; height: 18px; border-radius: 50%; background: #EFE6D6; color: #7A6350; font-size: 10px; font-weight: bold; text-align: center; line-height: 18px; }
            .screenshot { width: 100%; border: 1px solid #EFE6D6; border-radius: 6px; margin-top: 4px; }
            .chapter { page-break-inside: avoid; margin-bottom: 18px; }
            .chapter h2 { font-size: 16px; color: #fff; background: #7A6350; padding: 8px 12px; border-radius: 4px; margin: 0 0 10px; }
            .chapter-number { display: inline-block; width: 20px; height: 20px; border-radius: 50%; background: #C8A463; color: #fff; text-align: center; line-height: 20px; font-size: 10px; margin-right: 8px; }
            .item { background: #FBF8F0; border: 1px solid #EFE6D6; border-left: 3px solid #A3B08C; border-radius: 4px; padding: 8px 12px; margin-bottom: 8px; }
            .item h3 { font-size: 12px; color: #7A6350; margin: 0 0 4px; }
            .item p { margin: 0; color: #2E2A26; }
            .faq-section { background: none; }
            .faq-item { background: #FBF8F0; border: 1px solid #EFE6D6; border-radius: 4px; padding: 10px 12px; margin-bottom: 8px; page-break-inside: avoid; }
            .faq-q { margin: 0 0 4px; color: #7A6350; font-weight: bold; }
            .faq-a { margin: 0; color: #2E2A26; }
            .faq-q i, .faq-a i { color: #C8A463; font-style: normal; font-weight: bold; margin-right: 4px; }
            .footer-note { margin-top: 30px; text-align: center; font-size: 9px; color: #6f5c50; }
        ';
    }
}
