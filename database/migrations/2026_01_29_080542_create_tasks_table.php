<?php

use App\Enums\StatusType;
use App\Enums\ImportanceType;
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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->string('title');
            $table->string('description')->nullable();
            $table->enum('status', array_column(StatusType::cases(),'value'))->default(StatusType::Todo->value);
            $table->enum('importance', array_column(ImportanceType::cases(),'value'))->default(ImportanceType::Low->value);
            $table->date('deadline')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
