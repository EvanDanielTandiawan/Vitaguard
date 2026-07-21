<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_cannot_delete_article_and_is_redirected_with_error_message(): void
    {
        $user = User::factory()->create(['role' => 'member']);
        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Test Article',
            'slug' => 'test-article',
            'content' => 'Body',
            'status' => 'draft',
            'image' => 'default-image.png',
        ]);

        $response = $this->actingAs($user)->delete(route('articles.destroy', $article));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Only admins are allowed to perform this operation');
    }

    public function test_member_cannot_delete_service_and_is_redirected_with_error_message(): void
    {
        $user = User::factory()->create(['role' => 'member']);
        $category = Category::create([
            'category_name' => 'Test Category',
            'image' => 'default-image.png',
        ]);
        $service = Service::create([
            'service_name' => 'Test Service',
            'description' => 'Desc',
            'availability' => 'available',
            'price' => 100000,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->delete(route('services.destroy', $service));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Only admins are allowed to perform this operation');
    }
}
