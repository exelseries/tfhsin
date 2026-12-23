<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Point existing email_campaigns sender defaults/rows at THSIN.
     *
     * Editing the original create-table migration only helps fresh installs,
     * so existing databases need this follow-up. Column-default changes are
     * driver-specific; row updates are portable.
     */
    public function up(): void
    {
        if (! Schema::hasTable('email_campaigns')) {
            return;
        }

        DB::table('email_campaigns')
            ->where('from_name', 'X-NGO Foundation')
            ->update(['from_name' => 'THSIN']);

        DB::table('email_campaigns')
            ->where('from_email', 'info@xngo.org.ng')
            ->update(['from_email' => 'info@tfhsin.org']);

        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE email_campaigns ALTER COLUMN from_name SET DEFAULT 'THSIN'");
            DB::statement("ALTER TABLE email_campaigns ALTER COLUMN from_email SET DEFAULT 'info@tfhsin.org'");
        }
        // SQLite cannot alter column defaults in place; fresh installs get the
        // corrected defaults from the create-table migration, and the row
        // updates above cover existing data. The application always sets
        // sender fields explicitly when creating campaigns via Filament.
    }

    public function down(): void
    {
        // Intentionally irreversible: do not restore placeholder sender details.
    }
};
