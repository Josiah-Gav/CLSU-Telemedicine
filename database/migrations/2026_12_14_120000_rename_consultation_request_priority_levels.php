<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // MySQL requires the old and new enum values to coexist while rows are
        // being converted. SQLite does not enforce enum values in this project.
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement(<<<'SQL'
            ALTER TABLE consultation_requests
            MODIFY COLUMN priority_level ENUM('High', 'Normal', 'Priority', 'Non-priority') NULL DEFAULT NULL
        SQL);

        DB::table('consultation_requests')
            ->where('priority_level', 'High')
            ->update(['priority_level' => 'Priority']);

        DB::table('consultation_requests')
            ->where('priority_level', 'Normal')
            ->update(['priority_level' => 'Non-priority']);

        DB::statement(<<<'SQL'
            ALTER TABLE consultation_requests
            MODIFY COLUMN priority_level ENUM('Non-priority', 'Priority') NULL DEFAULT NULL
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement(<<<'SQL'
            ALTER TABLE consultation_requests
            MODIFY COLUMN priority_level ENUM('Non-priority', 'Priority', 'High', 'Normal') NULL DEFAULT NULL
        SQL);

        DB::table('consultation_requests')
            ->where('priority_level', 'Priority')
            ->update(['priority_level' => 'High']);

        DB::table('consultation_requests')
            ->where('priority_level', 'Non-priority')
            ->update(['priority_level' => 'Normal']);

        DB::statement(<<<'SQL'
            ALTER TABLE consultation_requests
            MODIFY COLUMN priority_level ENUM('High', 'Normal') NULL DEFAULT NULL
        SQL);
    }
};
