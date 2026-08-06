<?php

namespace Config;

/**
 * Paths
 *
 * Holds the paths that are used by the system to
 * locate the main directories, app, system, etc.
 *
 * Modifying these allows you to restructure your application,
 * share a system folder between multiple applications, and more.
 *
 * All paths are relative to the project's root folder.
 *
 * NOTE: This class is required prior to Autoloader instantiation,
 *       and does not extend BaseConfig.
 */
class Paths
{
    /**
     * ---------------------------------------------------------------
     * SYSTEM FOLDER NAME
     * ---------------------------------------------------------------
     */
    public string $systemDirectory = __DIR__ . '/../../system';

    /**
     * ---------------------------------------------------------------
     * APPLICATION FOLDER NAME
     * ---------------------------------------------------------------
     */
    public string $appDirectory = __DIR__ . '/..';

    /**
     * ---------------------------------------------------------------
     * WRITABLE DIRECTORY NAME
     * ---------------------------------------------------------------
     *
     * Pada lingkungan serverless (Vercel/Lambda), filesystem bersifat
     * read-only kecuali /tmp. Otomatis dialihkan ke /tmp/ci4writable.
     */
    public string $writableDirectory;

    /**
     * ---------------------------------------------------------------
     * TESTS DIRECTORY NAME
     * ---------------------------------------------------------------
     */
    public string $testsDirectory = __DIR__ . '/../../tests';

    /**
     * ---------------------------------------------------------------
     * VIEW DIRECTORY NAME
     * ---------------------------------------------------------------
     */
    public string $viewDirectory = __DIR__ . '/../Views';

    /**
     * ---------------------------------------------------------------
     * ENVIRONMENT DIRECTORY NAME
     * ---------------------------------------------------------------
     */
    public string $envDirectory = __DIR__ . '/../../';

    public function __construct()
    {
        // Deteksi Vercel / AWS Lambda serverless environment
        $isServerless = isset($_ENV['VERCEL'])
            || isset($_ENV['VERCEL_ENV'])
            || isset($_ENV['AWS_LAMBDA_FUNCTION_NAME'])
            || (php_uname('s') === 'Linux' && !is_writable(__DIR__ . '/../../writable'));

        if ($isServerless) {
            $tmpPath = '/tmp/ci4writable';

            // Buat direktori yang dibutuhkan CI4 di /tmp
            foreach (['', '/cache', '/debugbar', '/logs', '/session', '/tmp', '/uploads'] as $sub) {
                $dir = $tmpPath . $sub;
                if (!is_dir($dir)) {
                    @mkdir($dir, 0777, true);
                }
            }

            $this->writableDirectory = $tmpPath;
        } else {
            $this->writableDirectory = __DIR__ . '/../../writable';
        }
    }
}
