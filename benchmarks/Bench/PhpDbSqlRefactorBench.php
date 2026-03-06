<?php

declare(strict_types=1);

namespace Benchpress\Bench;

use Benchpress\AbstractBench;
use PhpBench\Attributes as Bench;
use PhpDb\Adapter\Adapter;
use PhpDb\Adapter\Platform\PlatformInterface;
use PhpDb\Mysql\Driver as Mysql;
use PhpDb\Mysql\Statement;
use PhpDb\Mysql\Connection;
use PhpDb\Mysql\Result;
use PhpDb\Mysql\AdapterPlatform as MysqlPlatform;
use PhpDb\Sql\Argument\Identifier;
use PhpDb\Sql\Where;

class PhpDbSqlRefactorBench extends AbstractBench implements SqlBenchInterface
{
    private Mysql $driver;
    private PlatformInterface $platform;

    protected function getSubjectKey(): string
    {
        return 'phpdb-sql-refactor';
    }

    protected function init(): void
    {
        $this->driver = new Mysql(new Connection([
            'database' => getenv('DB_DATABASE'),
            'username' => getenv('DB_USERNAME'),
            'password' => getenv('DB_PASSWORD'),
            'hostname' => getenv('DB_HOST'),
        ]), new Statement(), new Result());

        $this->platform = new MysqlPlatform($this->driver);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1a_BuildSelectSimple(): void
    {
        $select = new \PhpDb\Sql\Select('film');
        $select->where(['film_id' => 1]);
        $sql = $select->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1b_BuildSelectComplex(): void
    {
        $select = new \PhpDb\Sql\Select('film');
        $select->join('film_actor', 'film.film_id = film_actor.film_id', []);
        $select->join('actor', 'film_actor.actor_id = actor.actor_id', ['first_name', 'last_name']);
        $select->where(['film.rating' => 'PG']);
        $select->order('film.title ASC');
        $select->limit(10);
        $sql = $select->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1c_BuildInsert(): void
    {
        $insert = new \PhpDb\Sql\Insert('actor');
        $insert->values(['first_name' => 'TEST', 'last_name' => 'ACTOR']);
        $sql = $insert->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1d_BuildUpdate(): void
    {
        $update = new \PhpDb\Sql\Update('actor');
        $update->set(['first_name' => 'UPDATED']);
        $update->where(['actor_id' => 1]);
        $sql = $update->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1e_BuildDelete(): void
    {
        $delete = new \PhpDb\Sql\Delete('actor');
        $delete->where(['actor_id' => 1]);
        $sql = $delete->getSqlString($this->platform);
    }
}
