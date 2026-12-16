<?php

namespace App\Core;

final class AdminRoles
{
    public const TEAM = [
        'co_owner' => ['Co-propriétaire', 'Accès complet, identique au propriétaire : réglages, utilisateurs, sauvegardes et tout le reste.'],
        'staff' => ['Équipe boutique', 'Tableau de bord, commandes, produits, stock et promotions.'],
        'catalogue' => ['Catalogue', 'Produits, stock, arrivages, importations et promotions.'],
        'orders' => ['Commandes', 'Consultation des commandes et gestion des expéditions.'],
    ];

    public static function label(string $role): string
    {
        return $role === 'owner' ? 'Propriétaire' : (self::TEAM[$role][0] ?? 'Accès inconnu');
    }

    public static function isOwner(string $role): bool
    {
        return $role === 'owner' || $role === 'co_owner';
    }

    public static function allows(string $role, string $path, bool $ownerOnly = false): bool
    {
        if (self::isOwner($role)) return true;
        if ($ownerOnly || !isset(self::TEAM[$role])) return false;

        $section = explode('/', $path, 4)[2] ?? '';
        return match ($section) {
            'profil', 'deconnexion' => true,
            '' => $role === 'staff',
            'commandes' => in_array($role, ['staff', 'orders'], true),
            'produits', 'arrivages', 'catalogue', 'soldes', 'categories' => in_array($role, ['staff', 'catalogue'], true),
            default => false,
        };
    }

    public static function home(string $role): string
    {
        return match ($role) {
            'catalogue' => '/admin/produits',
            'orders' => '/admin/commandes',
            default => '/admin',
        };
    }
}
