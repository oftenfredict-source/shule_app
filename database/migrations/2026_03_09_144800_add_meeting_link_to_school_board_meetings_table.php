<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('school_board_meetings')) {
            return;
        }

        Schema::table('school_board_meetings', function (Blueprint $table) {
            if (!Schema::hasColumn('school_board_meetings', 'meeting_link')) {
                $table->string('meeting_link', 500)->nullable()->after('venue');
            }
            if (!Schema::hasColumn('school_board_meetings', 'meeting_platform')) {
                $table->string('meeting_platform', 40)->nullable()->after('meeting_link');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('school_board_meetings')) {
            return;
        }

        Schema::table('school_board_meetings', function (Blueprint $table) {
            if (Schema::hasColumn('school_board_meetings', 'meeting_platform')) {
                $table->dropColumn('meeting_platform');
            }
            if (Schema::hasColumn('school_board_meetings', 'meeting_link')) {
                $table->dropColumn('meeting_link');
            }
        });
    }
};
