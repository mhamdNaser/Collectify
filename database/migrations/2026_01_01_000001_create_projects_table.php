<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('projects',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('name',100);$t->json('design');$t->timestamps();$t->index(['user_id','updated_at']);});}
 public function down():void {Schema::dropIfExists('projects');}
};
