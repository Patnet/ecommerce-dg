<?php

use App\Core\AdminRoles;
use PHPUnit\Framework\TestCase;

class AdminRolesTest extends TestCase
{
    public function test_co_owner_label_is_co_proprietaire(): void
    {
        $this->assertSame('Co-propriétaire', AdminRoles::label('co_owner'));
    }

    public function test_co_owner_allows_everything_like_owner(): void
    {
        $this->assertTrue(AdminRoles::allows('co_owner', '/admin/reglages'));
        $this->assertTrue(AdminRoles::allows('co_owner', '/admin/utilisateurs'));
        $this->assertTrue(AdminRoles::allows('co_owner', '/admin/sauvegardes'));
        $this->assertTrue(AdminRoles::allows('co_owner', '/admin/commandes'));
    }

    public function test_co_owner_passes_owner_only_gate(): void
    {
        $this->assertTrue(AdminRoles::allows('co_owner', '/admin/reglages', true));
    }

    public function test_co_owner_home_is_dashboard(): void
    {
        $this->assertSame('/admin', AdminRoles::home('co_owner'));
    }

    public function test_is_owner_helper_treats_owner_and_co_owner_as_owner(): void
    {
        $this->assertTrue(AdminRoles::isOwner('owner'));
        $this->assertTrue(AdminRoles::isOwner('co_owner'));
        $this->assertFalse(AdminRoles::isOwner('staff'));
    }
}
