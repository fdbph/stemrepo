<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Artisan;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\File;
    use Spatie\DbDumper\Databases\MySql;
    use Carbon\Carbon;

    class BackupController extends Controller
    {
        public function index() {
            $databaseName = config('database.connections.mysql.database');
            $backupPath = storage_path('/' . date('Y-m-d_H-i-s') . '_backup.sql');

            $tables = DB::select('SHOW TABLES');
            $sql = '';

            foreach ($tables as $table) {
                $tableName = reset($table);
                $createTable = DB::select("SHOW CREATE TABLE $tableName")[0]->{'Create Table'};
                $sql .= $createTable . ";\n\n";

                $rows = DB::table($tableName)->get();
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $columns = implode('`, `', array_keys($rowArray));
                    $values = implode("', '", array_map('addslashes', array_values($rowArray)));
                    $sql .= "INSERT INTO `$tableName` (`$columns`) VALUES ('$values');\n";
                }

                $sql .= "\n\n";
            }

            file_put_contents($backupPath, $sql);

            return response()->download($backupPath);

        }
    }
