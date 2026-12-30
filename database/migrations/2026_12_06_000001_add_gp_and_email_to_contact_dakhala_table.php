<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The model, the public "dakhala" form and the admin list all use these
// columns, but the live table was created without them.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_dakhala', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_dakhala', 'gp_name_in_url')) {
                $table->string('gp_name_in_url')->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('contact_dakhala', 'applicant_email')) {
                $table->string('applicant_email')->nullable()->after('applicant_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_dakhala', function (Blueprint $table) {
            if (Schema::hasColumn('contact_dakhala', 'applicant_email')) {
                $table->dropColumn('applicant_email');
            }
            if (Schema::hasColumn('contact_dakhala', 'gp_name_in_url')) {
                $table->dropIndex(['gp_name_in_url']);
                $table->dropColumn('gp_name_in_url');
            }
        });
    }
};
