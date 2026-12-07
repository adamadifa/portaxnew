<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username', 30)->nullable()->unique()->after('name');
            }
            if (! Schema::hasColumn('users', 'kode_cabang')) {
                $table->char('kode_cabang', 3)->default('PST')->after('remember_token');
            }
            if (! Schema::hasColumn('users', 'kode_dept')) {
                $table->char('kode_dept', 3)->default('AKT')->after('kode_cabang');
            }
            if (! Schema::hasColumn('users', 'kode_salesman')) {
                $table->char('kode_salesman', 7)->nullable()->after('kode_dept');
            }
            if (! Schema::hasColumn('users', 'dept_access')) {
                $table->longText('dept_access')->nullable()->after('kode_salesman');
            }
            if (! Schema::hasColumn('users', 'kode_regional')) {
                $table->char('kode_regional', 3)->nullable()->after('dept_access');
            }
            if (! Schema::hasColumn('users', 'status')) {
                $table->char('status', 1)->default('1')->after('kode_regional');
            }
            if (! Schema::hasColumn('users', 'last_seen')) {
                $table->timestamp('last_seen')->nullable()->after('updated_at');
            }
            if (! Schema::hasColumn('users', 'force_logout')) {
                $table->boolean('force_logout')->default(false)->after('last_seen');
            }
            if (! Schema::hasColumn('users', 'id_group_wa')) {
                $table->string('id_group_wa', 255)->nullable()->after('force_logout');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = ['username', 'kode_cabang', 'kode_dept', 'kode_salesman', 'dept_access', 'kode_regional', 'status', 'last_seen', 'force_logout', 'id_group_wa'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
