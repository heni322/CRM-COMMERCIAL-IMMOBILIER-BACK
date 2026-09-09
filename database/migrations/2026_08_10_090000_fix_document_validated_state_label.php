<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The document status shown in the offers list / document detail comes from
 * p_states.entitled. The label read "Validé" while the entity it qualifies is
 * feminine ("offre validée"), so the chip was grammatically wrong on screen.
 *
 * PStateSeeder has been updated too, but seeders do not re-run on an existing
 * database - hence this migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('p_states')
            ->where('model', 'DDocumentHeader')
            ->where('state', 8)
            ->update(['entitled' => 'Validée']);
    }

    public function down(): void
    {
        DB::table('p_states')
            ->where('model', 'DDocumentHeader')
            ->where('state', 8)
            ->update(['entitled' => 'Validé']);
    }
};
