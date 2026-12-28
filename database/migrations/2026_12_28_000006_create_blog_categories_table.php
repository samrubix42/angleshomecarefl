<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('blogs', function (Blueprint $table) {
            // Deleting a category keeps its posts, they just become uncategorised.
            $table->foreignId('blog_category_id')->nullable()->after('id')->constrained('blog_categories')->nullOnDelete();
        });

        // Put the posts brought over from the old website into a starter category.
        $id = DB::table('blog_categories')->insertGetId([
            'title' => 'In-Home Care',
            'slug' => 'in-home-care',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('blogs')->whereNull('blog_category_id')->update(['blog_category_id' => $id]);
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('blog_category_id');
        });

        Schema::dropIfExists('blog_categories');
    }
};
