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
        $sections = self::sections();
        $toc = '';
        $body = '';
        $number = 1;

        foreach ($sections as $section) {
            $toc .= '<li><span class="toc-number">' . $number . '</span><span>' . htmlspecialchars($section['title']) . '</span></li>';
            $body .= '<section class="chapter"><h2><span class="chapter-number">' . $number . '</span>' . htmlspecialchars($section['title']) . '</h2>';
            foreach ($section['items'] as $item) {
                $body .= '<div class="item"><h3>' . htmlspecialchars($item['title']) . '</h3><p>' . $item['body'] . '</p></div>';
            }
            $body .= '</section>';
            $number++;
        }

        $date = (new \DateTimeImmutable('now', new \DateTimeZone('Europe/London')))->format('d/m/Y');

        return '<!doctype html><html><head><meta charset="utf-8"><style>' . self::css() . '</style></head><body>'
            . '<div class="cover">'
            . '<img class="cover-logo" src="' . $logo . '" alt="">'
            . '<h1>Guide d\'administration</h1>'
            . '<p class="cover-subtitle">The Grace Collections by D&amp;G</p>'
            . '<p class="cover-date">Mis à jour le ' . $date . '</p>'
            . '</div>'
            . '<div class="toc"><h2>Sommaire</h2><ol>' . $toc . '</ol></div>'
            . $body
            . '<div class="footer-note"><p>Document interne — The Grace Collections by D&amp;G. Généré automatiquement depuis l\'administration du site.</p></div>'
            . '</body></html>';
    }

    private static function logoDataUri(): string
    {
        $path = dirname(__DIR__, 2) . '/public/assets/images/logo-dg.png';
        if (!is_file($path)) {
            return '';
        }

        return 'data:image/png;base64,' . base64_encode((string) file_get_contents($path));
    }

    /**
     * @return array<int, array{title: string, items: array<int, array{title: string, body: string}>}>
     */
    private static function sections(): array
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
            .cover { text-align: center; padding-top: 70mm; page-break-after: always; }
            .cover-logo { width: 110px; height: 110px; margin-bottom: 18px; }
            .cover h1 { font-size: 30px; color: #7A6350; margin: 0 0 8px; }
            .cover-subtitle { font-size: 16px; color: #C8A463; font-weight: bold; margin: 0 0 40px; letter-spacing: 0.5px; }
            .cover-date { font-size: 11px; color: #6f5c50; }
            .toc { page-break-after: always; }
            .toc h2 { color: #7A6350; font-size: 18px; border-bottom: 2px solid #C8A463; padding-bottom: 8px; }
            .toc ol { list-style: none; padding: 0; margin-top: 16px; }
            .toc li { display: flex; align-items: center; gap: 10px; padding: 7px 0; border-bottom: 1px solid #EFE6D6; font-size: 12px; }
            .toc-number { display: inline-block; width: 22px; height: 22px; border-radius: 50%; background: #C8A463; color: #fff; text-align: center; line-height: 22px; font-size: 11px; font-weight: bold; }
            .chapter { page-break-inside: avoid; margin-bottom: 18px; }
            .chapter h2 { font-size: 16px; color: #fff; background: #7A6350; padding: 8px 12px; border-radius: 4px; margin: 0 0 10px; }
            .chapter-number { display: inline-block; width: 20px; height: 20px; border-radius: 50%; background: #C8A463; color: #fff; text-align: center; line-height: 20px; font-size: 10px; margin-right: 8px; }
            .item { background: #FBF8F0; border: 1px solid #EFE6D6; border-left: 3px solid #A3B08C; border-radius: 4px; padding: 8px 12px; margin-bottom: 8px; }
            .item h3 { font-size: 12px; color: #7A6350; margin: 0 0 4px; }
            .item p { margin: 0; color: #2E2A26; }
            .footer-note { margin-top: 30px; text-align: center; font-size: 9px; color: #6f5c50; }
        ';
    }
}
