<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create permissions
        $permissions = [
            'create-post',
            'edit-post',
            'delete-post',
            'create-category',
            'edit-category',
            'delete-category',
            'create-tag',
            'edit-tag',
            'delete-tag',
            'create-comment',
            'edit-comment',
            'delete-comment',
            'manage-users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create admin role with all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // Create editor role
        $editorRole = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editorRole->syncPermissions([
            'create-post', 'edit-post', 'delete-post',
            'create-category', 'edit-category',
            'create-tag', 'edit-tag',
            'create-comment', 'edit-comment', 'delete-comment',
        ]);

        // Create user role
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $userRole->syncPermissions([
            'create-post', 'edit-post',
            'create-comment', 'edit-comment', 'delete-comment',
        ]);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        // Create a regular user
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Regular User',
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole($userRole);

        // Create sample categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech related posts'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'description' => 'Lifestyle related posts'],
            ['name' => 'Travel', 'slug' => 'travel', 'description' => 'Travel related posts'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Create sample tags
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'API', 'slug' => 'api'],
            ['name' => 'MySQL', 'slug' => 'mysql'],
            ['name' => 'REST', 'slug' => 'rest'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['slug' => $tag['slug']], $tag);
        }

        // Create sample posts
        $post1 = Post::firstOrCreate(
            ['slug' => 'getting-started-with-laravel'],
            [
                'user_id'      => $admin->id,
                'category_id'  => Category::where('slug', 'technology')->first()->id,
                'title'        => 'Getting Started with Laravel',
                'slug'         => 'getting-started-with-laravel',
                'excerpt'      => 'A beginner guide to Laravel framework.',
                'body'         => 'Laravel is a web application framework with expressive, elegant syntax. It provides tools for routing, sessions, caching, and more.',
                'status'       => 'published',
                'published_at' => now(),
            ]
        );
        $post1->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['laravel', 'php'])->pluck('id'));

        $post2 = Post::firstOrCreate(
            ['slug' => 'building-rest-apis'],
            [
                'user_id'      => $admin->id,
                'category_id'  => Category::where('slug', 'technology')->first()->id,
                'title'        => 'Building REST APIs',
                'slug'         => 'building-rest-apis',
                'excerpt'      => 'Learn how to build REST APIs with Laravel.',
                'body'         => 'REST APIs are a standard way of providing data to web and mobile applications. Laravel makes it easy to build robust APIs.',
                'status'       => 'published',
                'published_at' => now(),
            ]
        );
        $post2->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['api', 'rest', 'laravel'])->pluck('id'));

        // Create sample comments
        Comment::firstOrCreate(
            ['post_id' => $post1->id, 'user_id' => $user->id, 'body' => 'Great introduction to Laravel!'],
        );

        Comment::firstOrCreate(
            ['post_id' => $post2->id, 'user_id' => $user->id, 'body' => 'Very helpful API guide!'],
        );
    }
}
