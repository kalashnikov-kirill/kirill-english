<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('level', 10);
            $table->string('summary', 500);
            $table->text('content');
            $table->boolean('published')->default(true);
            $table->timestamps();
        });
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->string('status', 20)->default('pending');
            $table->unique(['lesson_id', 'user_id']);
            $table->timestamps();
        });
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('request_key', 32)->unique();
            $table->string('name', 80);
            $table->string('email', 120);
            $table->string('goal', 20);
            $table->string('level', 20);
            $table->text('comment');
            $table->boolean('consent');
            $table->string('status', 20)->default('new');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('applications');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('lessons');
    }
};
