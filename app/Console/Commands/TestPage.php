<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;

class TestPage extends Command
{
    protected $signature = 'test:page';
    public function handle()
    {
        $user = \App\Models\User::first();
        auth()->login($user);
        $request = \Illuminate\Http\Request::create('/admin/pages', 'GET');
        $response = app(\Illuminate\Contracts\Http\Kernel::class)->handle($request);
        echo "Status: " . $response->getStatusCode() . "\n";
        file_put_contents(base_path('scratch/response.html'), $response->getContent());
    }
}
