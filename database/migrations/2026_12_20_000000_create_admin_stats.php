<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('users',function(Blueprint $t){
   $t->boolean('is_admin')->default(false);
   $t->timestamp('last_login_at')->nullable()->index();
  });
  Schema::create('site_views',function(Blueprint $t){
   $t->id();
   $t->timestamp('visited_at')->index();
   $t->string('page',24);
   $t->string('source',120);
   $t->string('visitor',64)->index();
  });
 }
 public function down():void {
  Schema::dropIfExists('site_views');
  Schema::table('users',fn(Blueprint $t)=>$t->dropColumn(['is_admin','last_login_at']));
 }
};
