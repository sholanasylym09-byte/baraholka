<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('adverts', function(Blueprint $table){ $table->id(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->foreignId('category_id')->constrained()->restrictOnDelete(); $table->string('title'); $table->text('description'); $table->decimal('price',10,2)->default(0); $table->string('status',20)->default('pending')->index(); $table->unsignedBigInteger('views')->default(0); $table->timestamp('published_at')->nullable(); $table->timestamps(); $table->index(['status','published_at']); }); }
 public function down(): void { Schema::dropIfExists('adverts'); }
};