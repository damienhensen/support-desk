<?php

use App\Enums\OrganizationIndustry;
use App\Enums\OrganizationSize;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            // Org info
            $table->string('name');
            $table->string('website')->nullable();
            $table->enum('industry', OrganizationIndustry::cases())->default(OrganizationIndustry::UNKNOWN);
            $table->enum('size', OrganizationSize::cases())->default(OrganizationSize::UNKNOWN);
            $table->text('description')->nullable();

            // Org main contact info
            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->string('contact_job')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
