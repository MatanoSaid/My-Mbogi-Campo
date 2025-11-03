<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class TestWritePermission extends Command
{
    protected $signature = 'test:write';
    protected $description = 'Test write permissions';

    public function handle()
    {
        $testFile = 'livewire-tmp/test.txt';
        
        try {
            Storage::disk('public')->put($testFile, 'test');
            $exists = Storage::disk('public')->exists($testFile);
            
            if ($exists) {
                Storage::disk('public')->delete($testFile);
                $this->info('✓ Write successful! PHP can write to the directory.');
            } else {
                $this->error('✗ Write failed! PHP cannot write to the directory.');
            }
        } catch (\Exception $e) {
            $this->error('✗ Error: ' . $e->getMessage());
        }
    }
}