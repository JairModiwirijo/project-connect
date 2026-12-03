<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Brings tables imported from the older SQL schema (company, assignment,
 * application) in line with what the application code expects.
 *
 * Every step checks first, so on a fresh database (where the 2024_01_01_*
 * migrations created the tables) this migration changes nothing.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- company -------------------------------------------------------
        // The old schema points company.user_id at the legacy `user` table;
        // the app logs in against `users`, so that constraint blocks new rows.
        $this->dropForeignKeyTo('company', 'user_id', 'user');

        Schema::table('company', function (Blueprint $table) {
            if (! Schema::hasColumn('company', 'email')) {
                $table->string('email')->nullable()->after('description');
            }
            if (! Schema::hasColumn('company', 'city')) {
                $table->string('city')->nullable()->after('website');
            }
            if (! Schema::hasColumn('company', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        if (Schema::hasColumn('company', 'location')) {
            DB::table('company')->whereNull('city')->update(['city' => DB::raw('location')]);
        }

        // ---- assignment ----------------------------------------------------
        if (! Schema::hasColumn('assignment', 'is_published')) {
            Schema::table('assignment', function (Blueprint $table) {
                $table->boolean('is_published')->default(false)->after('description');
            });

            if (Schema::hasColumn('assignment', 'status')) {
                DB::table('assignment')->update([
                    'is_published' => DB::raw("status = 'published'"),
                ]);
            }
        }

        Schema::table('assignment', function (Blueprint $table) {
            if (! Schema::hasColumn('assignment', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        // ---- application ---------------------------------------------------
        Schema::table('application', function (Blueprint $table) {
            if (! Schema::hasColumn('application', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('assignment_id');
            }
            if (! Schema::hasColumn('application', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (! Schema::hasColumn('application', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        // Old-schema columns the app never fills must not block inserts.
        if (Schema::hasColumn('application', 'student_id')) {
            Schema::table('application', function (Blueprint $table) {
                $table->unsignedBigInteger('student_id')->nullable()->change();
            });
        }
        Schema::table('application', function (Blueprint $table) {
            $table->text('motivation')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Intentionally left empty: removing these columns would break the app.
    }

    private function dropForeignKeyTo(string $table, string $column, string $referencedTable): void
    {
        $keys = DB::select(
            'SELECT constraint_name AS name FROM information_schema.key_column_usage
             WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ? AND referenced_table_name = ?',
            [$table, $column, $referencedTable]
        );

        foreach ($keys as $key) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$key->name}`");
        }
    }
};
