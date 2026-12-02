<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_packages')) {
            Schema::table('home_packages', function (Blueprint $table) {
                if (!Schema::hasColumn('home_packages', 'classID')) {
                    $table->unsignedBigInteger('classID')->nullable()->after('class_subjectID');
                }
                if (!Schema::hasColumn('home_packages', 'subclassID')) {
                    $table->unsignedBigInteger('subclassID')->nullable()->after('classID');
                }
                if (!Schema::hasColumn('home_packages', 'released_by_type')) {
                    $table->string('released_by_type', 20)->nullable()->after('teacherID');
                }
                if (!Schema::hasColumn('home_packages', 'released_by_name')) {
                    $table->string('released_by_name', 255)->nullable()->after('released_by_type');
                }
            });

            // Released by admin => no teacher attached to the package.
            Schema::table('home_packages', function (Blueprint $table) {
                $table->unsignedBigInteger('teacherID')->nullable()->change();
            });

            Schema::table('home_packages', function (Blueprint $table) {
                $table->index(['schoolID', 'classID', 'subclassID'], 'home_packages_school_class_idx');
            });
        }

        if (!Schema::hasTable('home_package_releasers')) {
            Schema::create('home_package_releasers', function (Blueprint $table) {
                $table->id('releaserID');
                $table->unsignedBigInteger('schoolID');
                $table->unsignedBigInteger('teacherID');
                $table->boolean('is_active')->default(true);
                $table->string('assigned_by', 255)->nullable();
                $table->timestamps();

                $table->unique(['schoolID', 'teacherID'], 'hp_releasers_school_teacher_unique');
                $table->index('schoolID');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_package_releasers');

        if (Schema::hasTable('home_packages')) {
            Schema::table('home_packages', function (Blueprint $table) {
                try {
                    $table->dropIndex('home_packages_school_class_idx');
                } catch (\Throwable $e) {
                }
            });

            Schema::table('home_packages', function (Blueprint $table) {
                foreach (['released_by_name', 'released_by_type', 'subclassID', 'classID'] as $col) {
                    if (Schema::hasColumn('home_packages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
