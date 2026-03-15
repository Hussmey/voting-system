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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained()->cascadeOnDelete();
            $table->foreignId('master_list_id')->nullable()
                  ->constrained('master_lists')->cascadeOnDelete();

            $table->string('cookie_uuid', 64)->nullable();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->enum('gender', ['male','female'])->nullable();
            $table->enum('age_range', ['lt18','18_30','30_45','45_65','gt60'])->nullable();
            $table->enum('residency', ['y_y','y_n','n_y','n_n'])->nullable();

            $table->timestamp('cast_at')->useCurrent();
            $table->timestamps();

            $table->unique(['survey_id','cookie_uuid']);
            $table->index(['survey_id','master_list_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
