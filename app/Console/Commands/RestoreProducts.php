<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RestoreProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:restore';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore all products to the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Restoring products to database...');
        
        $seeder = new ProductSeeder();
        $seeder->setCommand($this);
        $seeder->run();
        
        $this->info('✅ Products restored successfully!');
        
        return Command::SUCCESS;
    }
}
