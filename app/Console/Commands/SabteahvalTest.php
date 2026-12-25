<?php

namespace App\Console\Commands;

use App\Services\Sabteahval\Estelam4Exception;
use App\Services\Sabteahval\GetEstelam4Service;
use Illuminate\Console\Command;

/** php artisan sabteahval:test 0012345678 13680318 — manual check from the server terminal */
class SabteahvalTest extends Command
{
    protected $signature = 'sabteahval:test {nin} {birthDate}';
    protected $description = 'Test getEstelam4 inquiry (prints masked result)';

    public function handle(GetEstelam4Service $s): int
    {
        try {
            $r = $s->inquire($this->argument('nin'), $this->argument('birthDate'));
        } catch (Estelam4Exception $e) {
            $this->error($e->userMessage . '  | ' . $e->getMessage() . ' | trace=' . ($e->traceId ?? '-'));
            return self::FAILURE;
        }
        $this->info('OK trace=' . ($r->traceId ?? '-'));
        $this->line("name: {$r->name} {$r->family} | father: {$r->fatherName} | gender: {$r->genderLabel()} | dead: " . ($r->isDeceased() ? 'yes' : 'no'));
        $this->line('exceptions: ' . json_encode($r->exceptions, JSON_UNESCAPED_UNICODE));
        return self::SUCCESS;
    }
}
