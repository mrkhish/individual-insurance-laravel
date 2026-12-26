<?php

namespace App\Console\Commands;

use App\Exceptions\SabteahvalException;
use App\Services\Sabteahval\GetEstelam3Service;
use App\Services\Sabteahval\SabteahvalSupport;
use Illuminate\Console\Command;

/** php artisan sabteahval:test 0012345678 13680318 — manual check from the server terminal */
class SabteahvalTest extends Command
{
    protected $signature = 'sabteahval:test {nin} {birthDate}';
    protected $description = 'Test the getEstelam3 inquiry (prints a masked result)';

    public function handle(GetEstelam3Service $service): int
    {
        $nin = SabteahvalSupport::normalizeNin($this->argument('nin'));
        $bd  = SabteahvalSupport::normalizeBirthDate($this->argument('birthDate'));
        if (!$nin || !$bd) {
            $this->error('Invalid national ID or birth date.');
            return self::FAILURE;
        }

        try {
            $r = $service->fetchFromArray(['nin' => $nin, 'birthDate' => $bd]);
        } catch (SabteahvalException $e) {
            $this->error('Sabteahval error [' . ($e->getStatusCode() ?? '-') . ']: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->info('result=' . ($r->result ? 'true' : 'false') . ' message=' . $r->message);
        $this->line('name: ' . $r->nameDecoded() . ' ' . $r->familyDecoded() . ' | father: ' . $r->fatherNameDecoded());
        $this->line('deathStatus: ' . var_export($r->deathStatus, true) . ' | deathDate: ' . var_export($r->deathDate, true) . ' | exceptions: ' . ($r->hasExceptions() ? 'yes' : 'no'));
        return self::SUCCESS;
    }
}
