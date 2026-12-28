<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Start with the details the website already shows.
        $defaults = [
            'phone' => '+1 352 729 5459',
            'email' => 'info@angelshomecarefl.com',
            'address' => '3400, CR 19-A, Mt Dora, FL 32757, U. S.',
            'license' => '299995482',
            'instagram' => 'https://www.instagram.com/angelshomecarefl/',
            'facebook' => 'https://www.facebook.com/angelshomecarefl',
            'x' => 'https://x.com/angelshcfl',
            'pinterest' => 'https://www.pinterest.com/angelshomecarefl/',
        ];

        DB::table('settings')->insert(array_map(fn ($key, $value) => [
            'key' => $key,
            'value' => $value,
            'created_at' => now(),
            'updated_at' => now(),
        ], array_keys($defaults), $defaults));
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
