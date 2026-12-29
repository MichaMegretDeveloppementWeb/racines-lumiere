<?php

declare(strict_types=1);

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
        Schema::table('reviews', function (Blueprint $table): void {
            $table->string('source', 16)->default('booksy')->after('slug');
            $table->text('body')->nullable()->change();
            $table->date('reviewed_on')->nullable()->change();
        });

        // The default only exists to give the reviews already copied their platform.
        Schema::table('reviews', function (Blueprint $table): void {
            $table->string('source', 16)->change();
        });

        DB::statement(
            "ALTER TABLE reviews ADD CONSTRAINT reviews_source_is_known CHECK (source IN ('booksy', 'google'))"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE reviews DROP CONSTRAINT reviews_source_is_known');

        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropColumn('source');
            $table->text('body')->nullable(false)->change();
            $table->date('reviewed_on')->nullable(false)->change();
        });
    }
};
