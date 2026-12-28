<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('image')->nullable(); // "images/..." in public/, or a path on the public disk
            $table->longText('content'); // HTML from the rich text editor
            $table->date('published_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // Bring over the posts from the old website so the blog is not empty after migrating.
        $posts = [
            [
                'slug' => 'the-role-of-in-home-care-in-alzheimers-and-dementia-support',
                'title' => 'The Role of In-Home Care in Alzheimer’s and Dementia Support',
                'image' => 'images/blog-alzheimers.jpg',
                'meta_description' => 'Caring for a loved one with Alzheimer’s or dementia can be an emotionally and physically challenging experience.',
            ],
            [
                'slug' => 'how-home-care-improves-recovery-after-surgery-or-hospital-stays',
                'title' => 'How Home Care Improves Recovery After Surgery or Hospital Stays',
                'image' => 'images/blog-recovery.jpg',
                'meta_description' => 'Recovering from surgery or a hospital stay can be challenging for anyone, but for seniors, the process often requires additional support.',
            ],
            [
                'slug' => '5-signs-its-time-to-consider-in-home-care-for-your-loved-one',
                'title' => '5 Signs It’s Time to Consider In-Home Care for Your Loved One',
                'image' => 'images/blog-5-signs.jpg',
                'meta_description' => 'As our loved ones age, it’s natural for their needs to evolve. While we all want our seniors to maintain their independence, there may come a time when in-home care becomes necessary.',
            ],
        ];

        foreach ($posts as $i => $post) {
            DB::table('blogs')->insert([
                ...$post,
                'meta_title' => $post['title'],
                'content' => trim((string) file_get_contents(database_path("data/blogs/{$post['slug']}.html"))),
                'published_at' => '2025-03-15',
                'is_active' => true,
                'created_at' => now()->subMinutes(10 - $i),
                'updated_at' => now()->subMinutes(10 - $i),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
