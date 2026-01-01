<?php

declare(strict_types=1);

namespace App\Interfaces\Console\Commands;

use Illuminate\Console\Command;

class DummyCommand extends Command
{
    protected $signature = 'dummy:run';
    protected $description = 'Dummy command';

    public function handle(): int
    {
        return self::SUCCESS;
    }
}
