<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goal_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('color', 7)->default('#6c757d');
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });

        Schema::table('goals', function (Blueprint $table) {
            $table->foreignId('goal_category_id')->nullable()->after('user_id')
                ->constrained('goal_categories')->nullOnDelete();   // catégorie supprimée : l'objectif reste, sans catégorie
        });

        // Catégories par défaut pour les utilisateurs existants
        $defaults = [
            ['name' => 'Professionnel', 'color' => '#2f80ed'],
            ['name' => 'Vie',           'color' => '#27ae60'],
            ['name' => 'Langues',       'color' => '#f2994a'],
        ];
        $now = now();

        foreach (DB::table('users')->pluck('id') as $userId) {
            foreach ($defaults as $d) {
                DB::table('goal_categories')->insert($d + [
                    'user_id' => $userId, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('goals', function (Blueprint $table) {
            $table->dropConstrainedForeignId('goal_category_id');
        });
        Schema::dropIfExists('goal_categories');
    }
};