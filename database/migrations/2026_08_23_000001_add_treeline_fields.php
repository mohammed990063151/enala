<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('category')->nullable()->after('location');
            $table->string('city')->nullable()->after('category');
            $table->string('service_type')->nullable()->after('city');
            $table->string('client_name')->nullable()->after('service_type');
            $table->string('area')->nullable()->after('client_name');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('type')->default('individual')->after('id');
            $table->string('company_name')->nullable()->after('phone');
            $table->string('project_size')->nullable()->after('company_name');
            $table->string('budget')->nullable()->after('project_size');
            $table->string('deadline')->nullable()->after('budget');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['category', 'city', 'service_type', 'client_name', 'area']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['type', 'company_name', 'project_size', 'budget', 'deadline']);
        });
    }
};
