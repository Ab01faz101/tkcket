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
        Schema::create('webservice_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table->unsignedInteger('attempt_number');

            $table->boolean('success')->default(false);

            $table->unsignedSmallInteger('response_code')->nullable();

            $table->json('request_payload')->nullable();

            $table->longText('response_body')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['ticket_id', 'success']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webservice_logs');
    }
};
