<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('advert_photos',function(Blueprint $t){$t->id();$t->foreignId('advert_id')->constrained()->cascadeOnDelete();$t->string('path');$t->unsignedSmallInteger('position')->default(0);$t->timestamps();});
  Schema::create('advert_status_histories',function(Blueprint $t){$t->id();$t->foreignId('advert_id')->constrained()->cascadeOnDelete();$t->foreignId('moderator_id')->constrained('users')->restrictOnDelete();$t->string('from_status',20)->nullable();$t->string('to_status',20);$t->text('comment')->nullable();$t->timestamps();});
  Schema::create('login_attempts',function(Blueprint $t){$t->id();$t->string('login');$t->string('ip_address',45);$t->unsignedTinyInteger('attempts')->default(0);$t->timestamp('blocked_until')->nullable();$t->timestamps();$t->unique(['login','ip_address']);});
 }
 public function down(): void { Schema::dropIfExists('login_attempts'); Schema::dropIfExists('advert_status_histories'); Schema::dropIfExists('advert_photos'); }
};