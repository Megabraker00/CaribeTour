<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE clients MODIFY nationality VARCHAR(60) NULL');
        DB::statement('ALTER TABLE passengers MODIFY nationality VARCHAR(60) NULL');
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE clients MODIFY nationality VARCHAR(20) NULL');
        DB::statement('ALTER TABLE passengers MODIFY nationality VARCHAR(20) NULL');
    }
};
