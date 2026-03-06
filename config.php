<?php

/**
 * Benchmark subject configuration.
 *
 * Each entry in 'subjects' defines a library to benchmark.
 * The key (e.g., 'larry', 'moe') is used as:
 *   - The directory name under subjects/
 *   - The value returned by getSubjectKey() in benchmark classes
 *
 * 'shared' config is merged into every subject's composer.json.
 *
 * Example subjects (uncomment and customise):
 *
 * 'larry' => [
 *     'name'    => 'Larry (Stable)',
 *     'require' => [
 *         'vendor/package' => '^1.0',
 *     ],
 * ],
 *
 * 'moe' => [
 *     'name'         => 'Moe (Beta)',
 *     'require'      => [
 *         'vendor/package' => 'dev-feature-branch',
 *     ],
 *     'repositories' => [
 *         [
 *             'type' => 'vcs',
 *             'url'  => 'https://github.com/youruser/package.git',
 *         ],
 *     ],
 * ],
 *
 * 'curly' => [
 *     'name'         => 'Curly (Local)',
 *     'require'      => [
 *         'vendor/package' => '@dev',
 *     ],
 *     'repositories' => [
 *         [
 *             'type' => 'path',
 *             'url'  => '/absolute/path/to/local/package',
 *         ],
 *     ],
 * ],
 */

declare(strict_types=1);

return [
    'subjects' => [
        'laminas-db' => [
            'name'    => 'Laminas DB',
            'require' => [
                'laminas/laminas-db' => '^2.21',
            ],
        ],

        'phpdb-stable' => [
            'name'         => 'PhpDb Stable',
            'require'      => [
                'php-db/phpdb-mysql' => '0.2.0',
            ],
        ],

        'phpdb-sql-refactor' => [
            'name'         => 'PhpDb Sql Refactor',
            'require'      => [
                'php-db/phpdb'       => 'dev-sql-platform-refactor',
                'php-db/phpdb-mysql' => 'dev-sql-platform-refactor',
            ],
            'repositories' => [
                [
                    'type' => 'vcs',
                    'url'  => 'https://github.com/simon-mundy/phpdb.git',
                ],
                [
                    'type' => 'vcs',
                    'url'  => 'https://github.com/simon-mundy/phpdb-mysql.git',
                ],
            ],
        ],

        'doctrine-dbal' => [
            'name'    => 'Doctrine DBAL',
            'require' => [
                'doctrine/dbal' => '^4.0',
            ],
        ],
    ],

    /**
     * Shared Composer config applied to all subjects.
     */
    'shared' => [
        'minimum-stability' => 'dev',
        'prefer-stable'     => true,
        'require'           => [
            'php' => '^8.2',
        ],
    ],
];
