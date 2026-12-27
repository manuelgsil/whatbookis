<?php

namespace Tests;

use Illuminate\Support\Facades\DB;

/**
 * Runs a test against a throwaway copy of the committed catalogue, the same data that production serves.
 */
trait UsesCatalogue
{
    private string $catalogueCopy;

    protected function setUpUsesCatalogue(): void
    {
        $this->catalogueCopy = tempnam(sys_get_temp_dir(), 'wbi');
        copy(database_path('database.sqlite'), $this->catalogueCopy);

        config(['database.connections.sqlite.database' => $this->catalogueCopy]);
        DB::purge('sqlite');
    }

    protected function tearDownUsesCatalogue(): void
    {
        DB::purge('sqlite');
        unlink($this->catalogueCopy);
    }
}
