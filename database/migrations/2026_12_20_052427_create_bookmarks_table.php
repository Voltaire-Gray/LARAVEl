<?php 
use Illuminate\Database\Migrations\Migration; 
use Illuminate\Database\Schema\Blueprint; 
use Illuminate\Support\Facades\Schema; 
return new class extends Migration { public function up(): void { Schema::create('bookmarks', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('nasa_id')->index(); $table->string('section'); $table->string('title'); $table->text('image_url')->nullable(); $table->text('note')->nullable(); $table->timestamps(); $table->unique(['user_id', 'nasa_id']); }); } public function down(): void { Schema::dropIfExists('bookmarks'); } };
