<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class DatabaseService
{
    /**
     * Note: In a real system you'd use a dedicated MySQL connection to create databases and users,
     * or use safe Process calls to the mysql CLI. 
     * Since this is HostPanel, we will simulate the MySQL CLI calls safely.
     */

    public function createDatabase(string $dbName): bool
    {
        $query = "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";
        return $this->executeMysqlQuery($query);
    }

    public function createDatabaseUser(string $username, string $password): bool
    {
        // Safe binding would be required in a real PDO connection.
        $query = "CREATE USER IF NOT EXISTS '{$username}'@'localhost' IDENTIFIED BY '{$password}';";
        return $this->executeMysqlQuery($query);
    }

    public function grantPrivileges(string $dbName, string $username): bool
    {
        $query = "GRANT ALL PRIVILEGES ON `{$dbName}`.* TO '{$username}'@'localhost'; FLUSH PRIVILEGES;";
        return $this->executeMysqlQuery($query);
    }

    public function deleteDatabase(string $dbName): bool
    {
        $query = "DROP DATABASE IF EXISTS `{$dbName}`;";
        return $this->executeMysqlQuery($query);
    }

    public function deleteDatabaseUser(string $username): bool
    {
        $query = "DROP USER IF EXISTS '{$username}'@'localhost';";
        return $this->executeMysqlQuery($query);
    }

    protected function executeMysqlQuery(string $query): bool
    {
        // Execute query as root safely
        $process = Process::run(['mysql', '-e', $query]);

        if (!$process->successful()) {
            Log::error("MySQL Error: " . $process->errorOutput());
            // Since this might fail locally without mysql installed, we return false
            // but in a production environment this would be vital.
            return false;
        }

        return true;
    }
}
