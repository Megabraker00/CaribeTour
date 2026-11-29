<?php

use App\Models\Comment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        $now = now();

        foreach ([
            100 => ['name' => 'Publicado', 'slug' => 'published'],
            101 => ['name' => 'Pendiente', 'slug' => 'pending'],
        ] as $id => $status) {
            DB::table('statuses')->updateOrInsert(
                ['id' => $id],
                [
                    'name' => $status['name'],
                    'slug' => $status['slug'],
                    'statusable' => Comment::class,
                    'is_system' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('statuses')->where('statusable', Comment::class)->delete();
    }
};
