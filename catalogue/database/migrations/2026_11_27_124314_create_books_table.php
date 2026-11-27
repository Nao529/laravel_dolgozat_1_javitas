<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('cover_id')->constrained('covers');
            $table->integer('year');
            $table->timestamps();
        });

        DB::table('books')->insert([
            [
                'title' => 'A Kis Herceg',
                'cover_id' => 1,
                'year' => 1943,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Visszatérő álmom, hogy apám vállán ébredjek',
                'cover_id' => 2,
                'year' => 2024,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'A Da Vinci-kód',
                'cover_id' => 3,
                'year' => 2003,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
