<?php

namespace Modules\Core\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TableHelper
{
    /**
     * Fetch all data from the specified table if it exists.
     *
     * @param string $tableName
     * @return array|string
     */
    public static function fetchTableData(string $tableName)
    {
        // Check if the table exists
        if (!Schema::hasTable($tableName)) {
            return "The table '{$tableName}' does not exist.";
        }

        // Fetch all data from the table
        try {
            $data = DB::table($tableName)->get();
            return $data->toArray();
        } catch (\Exception $e) {
            return "An error occurred while fetching data: " . $e->getMessage();
        }
    }
}

