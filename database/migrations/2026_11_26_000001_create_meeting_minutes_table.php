<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meeting_minutes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->date('meeting_date');
            $table->time('meeting_time')->nullable();
            $table->string('location');
            $table->string('chairperson');
            $table->string('secretary');
            $table->text('attendees');
            $table->text('agenda');
            $table->longText('discussion');
            $table->longText('decisions');
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->timestamps();

            $table->index('meeting_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_minutes');
    }
};
