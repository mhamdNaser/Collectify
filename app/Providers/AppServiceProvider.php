<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        \Illuminate\Support\Facades\Event::listen([
            \Illuminate\Auth\Events\Login::class, \Illuminate\Auth\Events\Failed::class
        ], function($event){
            if(!request()->is('admin/login','api/login','api/register'))return;
            $success=$event instanceof \Illuminate\Auth\Events\Login;
            \Illuminate\Support\Facades\DB::table('login_events')->insert([
                'email'=>$success?$event->user->email:$event->credentials['email'],
                'channel'=>request()->is('admin/*')?'admin':(request()->is('api/register')?'register':'studio'),
                'success'=>$success,'created_at'=>now()
            ]);
        });
    }
}
