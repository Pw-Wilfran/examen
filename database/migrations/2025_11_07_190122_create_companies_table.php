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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 45);
            $table->string('nit', 45);
            $table->string('legal_name_company', 45);

            $table->string('legal_representative_name', 45);
            $table->string('legal_representative_lastname', 45);
            $table->string('legal_representative_dni', 45);
            $table->string('legal_representative_email', 45);
            $table->string('person_type', 45);

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
