<?php

declare(strict_types=1);

namespace Benchpress\Report;

use RuntimeException;

use function count;
use function escapeshellarg;
use function file_put_contents;
use function is_numeric;
use function is_string;
use function shell_exec;
use function sort;
use function sprintf;
use function sys_get_temp_dir;
use function tempnam;
use function trim;
use function unlink;
use function var_export;

class MemoryProfiler
{
    private string $scriptPath;

    public function __construct(string $bootstrapPath)
    {
        $path = tempnam(sys_get_temp_dir(), 'benchpress_mem_');
        if ($path === false) {
            throw new RuntimeException('Failed to create temporary file');
        }

        $this->scriptPath = $path;

        $script = "<?php\n"
            . sprintf("require %s;\n", var_export($bootstrapPath, true))
            . "\$c = \$argv[1];\n"
            . "\$m = \$argv[2];\n"
            . "\$i = new \$c();\n"
            . "if (method_exists(\$i, 'setUp')) {\n"
            . "    \$i->setUp();\n"
            . "}\n"
            . "\$before = memory_get_usage();\n"
            . "\$i->\$m();\n"
            . "\$after = memory_get_usage();\n"
            . "echo \$after - \$before;\n";

        file_put_contents($this->scriptPath, $script);
    }

    public function __destruct()
    {
        @unlink($this->scriptPath);
    }

    /**
     * Measure total peak process memory in an isolated subprocess, returning the median of N samples.
     */
    public function measure(string $class, string $method, int $samples = 3): ?float
    {
        $readings = [];

        for ($i = 0; $i < $samples; $i++) {
            $reading = $this->run($class, $method);
            if ($reading !== null) {
                $readings[] = $reading;
            }
        }

        if ($readings === []) {
            return null;
        }

        sort($readings);
        $count = count($readings);
        $mid   = (int) ($count / 2);

        if ($count % 2 === 0) {
            return ($readings[$mid - 1] + $readings[$mid]) / 2.0;
        }

        return $readings[$mid];
    }

    private function run(string $class, string $method): ?float
    {
        $cmd = sprintf(
            'XDEBUG_MODE=off php %s %s %s 2>/dev/null',
            escapeshellarg($this->scriptPath),
            escapeshellarg($class),
            escapeshellarg($method),
        );

        $output = shell_exec($cmd);

        if (! is_string($output) || ! is_numeric(trim($output))) {
            return null;
        }

        return (float) trim($output);
    }
}
