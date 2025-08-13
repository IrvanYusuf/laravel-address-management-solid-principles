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
        Schema::create('addresses', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->string('street', 100);
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('postal_code', 10);
            $table->timestamps();

            $table->foreignUuid("user_id")->constrained('users')->onDelete('cascade');
            $table->index('user_id', 'idx_user_id');

            $table->foreignUuid("contact_id")->constrained('contacts')->onDelete('cascade');
            $table->index('contact_id', 'idx_contact_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
