<?php
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('admin:create {email}',function(){
 $email=strtolower(trim($this->argument('email')));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>254||User::whereEmail($email)->exists()){
  $this->error('Use a valid, unused address. Existing users cannot be promoted here.');
  return 1;
 }
 $password=$this->secret('New admin password (14-72 bytes)');
 if(strlen((string)$password)<14||strlen($password)>72||$password!==$this->secret('Confirm password')){
  $this->error('Invalid password or confirmation.');
  return 1;
 }
 $admin=new User(['name'=>'Collectify Admin','email'=>$email,'password'=>$password]);
 $admin->is_admin=true;
 $admin->save();
 $this->info('Admin created. Sign in at /admin.');
});
