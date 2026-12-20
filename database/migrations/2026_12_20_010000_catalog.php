<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
 public function up():void {
  Schema::create('parts',function(Blueprint $t){
   $t->string('code',50)->primary();
   $t->string('name',80);
   $t->string('model',40);
   $t->json('definition');
  });
  foreach(json_decode(file_get_contents(database_path('catalog.json')),false,512,JSON_THROW_ON_ERROR) as $code=>$part){
   DB::table('parts')->insert(['code'=>$code,'name'=>$part->name,'model'=>$code,'definition'=>json_encode($part)]);
  }
  Schema::create('part_usage',function(Blueprint $t){
   $t->string('code',50);
   $t->date('day')->index();
   $t->unsignedBigInteger('total')->default(0);
   $t->primary(['code','day']);
   $t->foreign('code')->references('code')->on('parts');
  });
  Schema::create('login_events',function(Blueprint $t){
   $t->id();
   $t->string('email');
   $t->string('channel',20);
   $t->boolean('success');
   $t->timestamp('created_at')->index();
  });
 }
 public function down():void {
  foreach(['login_events','part_usage','parts'] as $table)Schema::dropIfExists($table);
 }
};
