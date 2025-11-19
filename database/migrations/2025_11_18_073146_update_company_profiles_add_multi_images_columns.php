<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCompanyProfilesAddMultiImagesColumns extends Migration
{
    public function up()
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            // Example: Add JSON columns to store multiple image paths
            $table->json('community_outreach_images')->nullable()->after('community_outreach');
            $table->json('tci_government_relations_images')->nullable()->after('tci_government_relations');
            $table->json('philippine_embassy_outreach_images')->nullable()->after('philippine_embassy_outreach');
            $table->json('awards_recognition_images')->nullable()->after('awards_recognition');
        });
    }

    public function down()
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'community_outreach_images',
                'tci_government_relations_images',
                'philippine_embassy_outreach_images',
                'awards_recognition_images',
            ]);
        });
    }
}
