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
        Schema::table('Leverancier', function (Blueprint $table): void {
            $table->unsignedInteger('ContactId')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('Leverancier')->whereNull('ContactId')->exists()) {
            throw new RuntimeException('Cannot require a supplier contact while suppliers have no contact data.');
        }

        Schema::table('Leverancier', function (Blueprint $table): void {
            $table->unsignedInteger('ContactId')->nullable(false)->change();
        });
    }
};
