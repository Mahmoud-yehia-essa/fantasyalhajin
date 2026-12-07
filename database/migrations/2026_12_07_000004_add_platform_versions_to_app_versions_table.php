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
        Schema::table('app_versions', function (Blueprint $table) {
            $table->string('android_version')->nullable()->after('version');
            $table->text('android_des')->nullable()->after('android_version');
            $table->enum('android_update_required', ['yes', 'no'])->default('no')->after('android_des');
            $table->enum('android_update_enabled', ['yes', 'no'])->default('yes')->after('android_update_required');

            $table->string('ios_version')->nullable()->after('android_update_enabled');
            $table->text('ios_des')->nullable()->after('ios_version');
            $table->enum('ios_update_required', ['yes', 'no'])->default('no')->after('ios_des');
            $table->enum('ios_update_enabled', ['yes', 'no'])->default('yes')->after('ios_update_required');
        });

        // Copy existing shared values into both Android and iOS columns
        DB::table('app_versions')->get()->each(function ($row) {
            $req = ($row->update_required ?? 'no') === 'yes' ? 'yes' : 'no';
            DB::table('app_versions')
                ->where('id', $row->id)
                ->update([
                    'android_version' => $row->version,
                    'android_des' => $row->des,
                    'android_update_required' => $req,
                    'android_update_enabled' => 'yes',
                    'ios_version' => $row->version,
                    'ios_des' => $row->des,
                    'ios_update_required' => $req,
                    'ios_update_enabled' => 'yes',
                ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropColumn([
                'android_version',
                'android_des',
                'android_update_required',
                'android_update_enabled',
                'ios_version',
                'ios_des',
                'ios_update_required',
                'ios_update_enabled',
            ]);
        });
    }
};
