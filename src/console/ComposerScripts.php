<?php
/**
 * CP Helper for Double Secret Agency
 *
 * Internal tools for the Craft CMS control panel.
 *
 * @author    Double Secret Agency
 * @link      https://www.doublesecretagency.com/
 * @copyright Copyright (c) 2023 Double Secret Agency
 */

namespace doublesecretagency\cp\console;

use Composer\Script\Event;

/**
 * Composer scripts
 *
 *   "scripts": {
 *     "import-db": "doublesecretagency\\cp\\console\\ComposerScripts::importDb"
 *   }
 *
 * @since 2.2.0
 */
class ComposerScripts
{

    /**
     * Import database from backup.
     *
     * Credentials come from the `~/.my.cnf` that DDEV provides.
     *
     * @param Event $event
     */
    public static function importDb(Event $event): void
    {
        // Define color codes
        $colorRed = "\033[31m";
        $colorGreen = "\033[32m";
        $colorYellow = "\033[33m";
        $colorReset = "\033[0m";

        // Get current database dump
        $files = glob(getcwd().'/db/*');
        $sql = ($files ? $files[0] : false);
        $filename = ($sql ? basename($sql) : false);

        // If no SQL file exists, exit immediately
        if (!$filename) {
            echo "{$colorRed}🚫 Unable to import, no backup file was found in the `db` directory.{$colorReset}\n";
            exit();
        }

        // Get full path to SQL file
        $filepath = escapeshellarg(getcwd()."/db/{$filename}");

        // Announce the import
        echo "\nIMPORTING: {$colorYellow}/db/{$filename}{$colorReset}\n";

        // Start from an empty database, so no leftover table can clash with the dump
        system('mysql -e "DROP DATABASE IF EXISTS db; CREATE DATABASE db"', $resetCode);

        // If the database couldn't be emptied, bail
        if (0 !== $resetCode) {
            echo "{$colorRed}🚫 Unable to import, the existing database couldn't be emptied.{$colorReset}\n";
            exit(1);
        }

        // Import the SQL file
        system("mysql db < {$filepath}", $importCode);

        // If the import failed, bail
        if (0 !== $importCode) {
            echo "{$colorRed}🚫 Database import failed, see the error above.{$colorReset}\n";
            exit(1);
        }

        // Confirm the import
        echo "{$colorGreen}Database import complete. 👍{$colorReset}\n\n";

        // Clear all caches
        system("php craft clear-caches/compiled-templates --color=1");
        system("php craft clear-caches/compiled-classes --color=1");
        system("php craft clear-caches/cp-resources --color=1");
        system("php craft clear-caches/data --color=1");
    }

}
