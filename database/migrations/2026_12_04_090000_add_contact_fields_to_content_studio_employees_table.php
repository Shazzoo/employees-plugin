<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_studio_employees', function (Blueprint $table): void {
            $table->string('email')->nullable()->after('role');
            $table->string('phone')->nullable()->after('email');
            $table->string('linkedin_url')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('content_studio_employees', function (Blueprint $table): void {
            $table->dropColumn(['email', 'phone', 'linkedin_url']);
        });
    }
};
