<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class AdminDatabaseController extends Controller
{
    /**
     * Show the database backup & export admin management view.
     */
    public function index(): View
    {
        $database = config('database.connections.' . config('database.default') . '.database');
        
        $tables = DB::select('SHOW TABLE STATUS');
        
        $totalSize = 0;
        $totalRows = 0;
        $tableDetails = [];

        foreach ($tables as $t) {
            $dataLength = $t->Data_length ?? 0;
            $indexLength = $t->Index_length ?? 0;
            $rows = $t->Rows ?? 0;
            $sizeBytes = $dataLength + $indexLength;

            $totalSize += $sizeBytes;
            $totalRows += $rows;

            $tableDetails[] = [
                'name' => $t->Name,
                'rows' => $rows,
                'size' => $this->formatBytes($sizeBytes),
                'engine' => $t->Engine,
                'collation' => $t->Collation,
            ];
        }

        return view('admin.settings.database', [
            'database' => $database,
            'tables' => $tableDetails,
            'totalTables' => count($tableDetails),
            'totalRows' => $totalRows,
            'totalSize' => $this->formatBytes($totalSize),
            'pageHeading' => 'Database Backup & Export',
        ]);
    }

    /**
     * Stream a complete SQL database dump for download.
     */
    public function export(Request $request): StreamedResponse
    {
        // Increase execution time & memory for large database dumps
        @ini_set('memory_limit', '512M');
        @ini_set('max_execution_time', '300');

        $dbName = config('database.connections.' . config('database.default') . '.database');
        $filename = $dbName . '_backup_' . date('Y-m-d_H-i-s') . '.sql';

        $excludeCache = $request->has('exclude_cache');

        $headers = [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ];

        return response()->stream(function () use ($dbName, $excludeCache) {
            $handle = fopen('php://output', 'w');

            // Header comments
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "-- Free Online Convert Database Dump\n");
            fwrite($handle, "-- Host: " . config('database.connections.' . config('database.default') . '.host') . "\n");
            fwrite($handle, "-- Database: {$dbName}\n");
            fwrite($handle, "-- Generation Time: " . date('r') . "\n");
            fwrite($handle, "-- PHP Version: " . phpversion() . "\n");
            fwrite($handle, "-- --------------------------------------------------------\n\n");

            fwrite($handle, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
            fwrite($handle, "START TRANSACTION;\n");
            fwrite($handle, "SET time_zone = \"+00:00\";\n");
            fwrite($handle, "SET foreign_key_checks = 0;\n\n");

            $tables = DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
            $tableKey = 'Tables_in_' . $dbName;

            foreach ($tables as $tableObj) {
                $tableName = $tableObj->$tableKey ?? current((array) $tableObj);

                // If excluding cache tables and table is cache/sessions
                if ($excludeCache && in_array($tableName, ['cache', 'cache_locks', 'sessions', 'job_batches'])) {
                    // Export structure only
                    $this->exportTableStructure($handle, $tableName);
                    continue;
                }

                // Export structure
                $this->exportTableStructure($handle, $tableName);

                // Export data in chunks to prevent memory spikes
                $this->exportTableData($handle, $tableName);
            }

            fwrite($handle, "SET foreign_key_checks = 1;\n");
            fwrite($handle, "COMMIT;\n\n");
            fwrite($handle, "-- Dump completed on " . date('Y-m-d H:i:s') . "\n");

            fclose($handle);
        }, 200, $headers);
    }

    protected function exportTableStructure($handle, string $tableName): void
    {
        fwrite($handle, "-- --------------------------------------------------------\n");
        fwrite($handle, "-- Table structure for table `{$tableName}`\n");
        fwrite($handle, "-- --------------------------------------------------------\n\n");
        fwrite($handle, "DROP TABLE IF EXISTS `{$tableName}`;\n");

        $createResult = DB::select("SHOW CREATE TABLE `{$tableName}`");
        if (!empty($createResult)) {
            $createSql = $createResult[0]->{'Create Table'} ?? '';
            fwrite($handle, $createSql . ";\n\n");
        }
    }

    protected function exportTableData($handle, string $tableName): void
    {
        $count = DB::table($tableName)->count();
        if ($count === 0) {
            return;
        }

        fwrite($handle, "-- Dumping data for table `{$tableName}`\n\n");

        $batchSize = 250;
        $batch = [];
        $columns = null;

        // Use cursor for memory-efficient streaming across any table without requiring an ORDER BY column
        foreach (DB::table($tableName)->cursor() as $row) {
            $batch[] = (array) $row;
            if (count($batch) >= $batchSize) {
                $this->writeInsertBatch($handle, $tableName, $batch, $columns);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            $this->writeInsertBatch($handle, $tableName, $batch, $columns);
        }

        fwrite($handle, "\n");
    }

    protected function writeInsertBatch($handle, string $tableName, array $rows, ?array &$columns): void
    {
        if (empty($rows)) {
            return;
        }

        if ($columns === null) {
            $columns = array_keys($rows[0]);
        }

        $escapedCols = array_map(function ($c) {
            return "`" . str_replace("`", "``", $c) . "`";
        }, $columns);
        $colsSql = implode(', ', $escapedCols);

        $valuesSqlList = [];
        $pdo = DB::getPdo();

        foreach ($rows as $rowArray) {
            $rowValues = [];
            foreach ($columns as $col) {
                $val = $rowArray[$col] ?? null;
                if ($val === null) {
                    $rowValues[] = 'NULL';
                } elseif (is_numeric($val) && !str_starts_with((string)$val, '0')) {
                    $rowValues[] = $val;
                } else {
                    $rowValues[] = $pdo->quote((string) $val);
                }
            }
            $valuesSqlList[] = "(" . implode(', ', $rowValues) . ")";
        }

        fwrite($handle, "INSERT INTO `{$tableName}` ({$colsSql}) VALUES\n" . implode(",\n", $valuesSqlList) . ";\n\n");
    }

    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
