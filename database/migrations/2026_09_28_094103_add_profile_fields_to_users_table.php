<?php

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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('client')->after('password'); //adding roles (es. Professional, Admin or Client) to table after 'password' column
            $table->string('slug')->nullable()->unique()->after('role');
            $table->string('business_name')->nullable();
            $table->text('bio')->nullable();
            $table->string('phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['role', 'slug', 'business_name', 'bio', 'phone']);
        });
    }
};
