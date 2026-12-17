<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('worker_survey_members')) {
            Schema::create('worker_survey_members', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('survey_response_id')->index();
                $table->unsignedBigInteger('published_form_id')->nullable()->index();
                $table->unsignedBigInteger('worker_id')->nullable()->index();
                $table->unsignedInteger('member_index')->default(1);
                $table->string('member_code', 30)->index();
                $table->string('full_name', 255);
                $table->string('relation', 100)->nullable();
                $table->string('caste', 100)->nullable();
                $table->string('dob', 30)->nullable();
                $table->unsignedInteger('age')->nullable();
                $table->string('has_voter_id', 20)->nullable();
                $table->string('voter_id_no', 100)->nullable()->index();
                $table->timestamps();

                $table->foreign('survey_response_id')
                    ->references('id')
                    ->on('worker_survey_responses')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_survey_members');
    }
};
