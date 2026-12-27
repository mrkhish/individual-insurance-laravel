<?php

namespace App\Console\Commands;

use App\Exceptions\GsbException;
use App\Services\Gsb\CustomerHasShebaIdService;
use Illuminate\Console\Command;

/**
 * Smoke test of the Central Bank Sheba-ownership service. Prints only matched / not matched /
 * the error kind and codes — never the inputs. Every call consumes quota.
 */
class GsbShebaTest extends Command
{
    protected $signature = 'gsb:sheba-test {nin : 10-digit national ID} {sheba : IR + 24 digits}';
    protected $description = 'Check that a Sheba belongs to a national ID (Central Bank CustomerHasShebaId)';

    public function handle(CustomerHasShebaIdService $service): int
    {
        try {
            $matched = $service->check((string) $this->argument('nin'), strtoupper((string) $this->argument('sheba')));
        } catch (GsbException $e) {
            $this->error('kind=' . $e->kind() . ' status=' . ($e->getStatusCode() ?? '-') . ' codes=' . implode(',', $e->errorCodes()));
            return self::FAILURE;
        }
        $this->info($matched ? 'MATCHED: the Sheba belongs to this national ID' : 'NOT MATCHED');
        return self::SUCCESS;
    }
}
