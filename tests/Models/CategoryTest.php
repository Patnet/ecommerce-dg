<?php

use App\Models\Category;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    public function test_create_inserts_a_new_category(): void
    {
        $id = Category::create('Garden', 'garden', null);

        $category = Category::find($id);
        $this->assertSame('Garden', $category['name']);
        $this->assertSame('garden', $category['slug']);
        $this->assertNull($category['parent_id']);
    }

    public function test_create_accepts_a_parent(): void
    {
        $parentId = $this->seedCategory('Home', 'home');
        $id = Category::create('Decor', 'decor', $parentId);

        $category = Category::find($id);
        $this->assertSame($parentId, $category['parent_id']);
    }

    public function test_update_changes_name_slug_and_parent(): void
    {
        $parentId = $this->seedCategory('Home', 'home');
        $id = $this->seedCategory('Decor', 'decor');

        Category::update($id, 'Decoration', 'decoration', $parentId);

        $category = Category::find($id);
        $this->assertSame('Decoration', $category['name']);
        $this->assertSame('decoration', $category['slug']);
        $this->assertSame($parentId, $category['parent_id']);
    }

    public function test_delete_removes_a_category_with_no_products(): void
    {
        $id = Category::create('Unused', 'unused', null);

        $this->assertTrue(Category::delete($id));
        $this->assertNull(Category::find($id));
    }

    public function test_delete_refuses_a_category_with_products(): void
    {
        $categoryId = $this->seedCategory();
        $this->seedProduct($categoryId, 'kettle');

        $this->assertFalse(Category::delete($categoryId));
        $this->assertNotNull(Category::find($categoryId));
    }

    public function test_all_includes_categories_without_products(): void
    {
        $id = Category::create('Empty', 'empty', null);

        $slugs = array_column(Category::all(), 'slug');
        $this->assertContains('empty', $slugs);
    }

    public function test_all_reports_product_count(): void
    {
        $categoryId = $this->seedCategory();
        $this->seedProduct($categoryId, 'teapot');
        $this->seedProduct($categoryId, 'saucer');

        $found = array_values(array_filter(Category::all(), static fn (array $c): bool => (int) $c['id'] === $categoryId))[0];
        $this->assertSame(2, (int) $found['product_count']);
    }
}
