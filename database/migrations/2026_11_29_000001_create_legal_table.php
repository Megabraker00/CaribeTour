<?php

use App\Models\Legal;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('legal', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->foreignId('status_id')->constrained('statuses');
            $table->foreignId('created_user_id')->constrained('users');
            $table->timestamps();
        });

        $now = now();
        DB::table('statuses')->insert([
            [
                'id' => 90,
                'name' => 'Publicado',
                'slug' => 'published',
                'statusable' => Legal::class,
                'is_system' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 91,
                'name' => 'Borrador',
                'slug' => 'draft',
                'statusable' => Legal::class,
                'is_system' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $userId = DB::table('users')->orderBy('id')->value('id');
        if ($userId === null) {
            return;
        }

        $pending = '<p>Este texto está pendiente de revisión.</p>';
        $rows = [
            ['Condiciones de uso', 'condiciones-de-uso'],
            ['Aviso legal', 'aviso-legal'],
            ['Política de privacidad', 'politica-de-privacidad'],
            ['Uso de cookies', 'uso-de-cookies'],
        ];

        foreach ($rows as [$name, $slug]) {
            DB::table('legal')->insert([
                'name' => $name,
                'slug' => $slug,
                'content' => $pending,
                'status_id' => 90,
                'created_user_id' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal');
        DB::table('statuses')->where('statusable', Legal::class)->delete();
    }
};
