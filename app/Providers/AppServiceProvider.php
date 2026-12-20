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
            $entry = [
                'email'=>$success?$event->user->email:$event->credentials['email'],
                'channel'=>request()->is('admin/*')?'admin':(request()->is('api/register')?'register':'studio'),
                'success'=>$success,'created_at'=>now()
            ];
            try {
                \Illuminate\Support\Facades\DB::table('login_events')->insert($entry);
            } catch (\Illuminate\Database\QueryException $e) {
                // Keep an audit record when the login history migration is pending.
                if (!in_array((string)$e->getCode(), ['42S02', '42P01'], true)
                    && !str_contains($e->getMessage(), 'no such table: login_events')) {
                    throw $e;
                }
                \Illuminate\Support\Facades\Log::warning('login_events missing; run migrations', [
                    'channel'=>$entry['channel'], 'success'=>$success,
                    'account'=>hash_hmac('sha256', strtolower($entry['email']), config('app.key')),
                ]);
            }
        });
    }
}
