<?php

declare(strict_types=1);

namespace Benchpress\Bench;

use Benchpress\AbstractBench;
use PhpBench\Attributes as Bench;

class LaminasDbBench extends AbstractBench implements SqlBenchInterface
{
    private \Laminas\Db\Adapter\Adapter $adapter;
    private \Laminas\Db\Adapter\Platform\PlatformInterface $platform;

    protected function getSubjectKey(): string
    {
        return 'laminas-db';
    }

    protected function init(): void
    {
        $this->adapter = new \Laminas\Db\Adapter\Adapter([
            'driver'   => 'Pdo_Mysql',
            'hostname' => getenv('DB_HOST'),
            'port'     => getenv('DB_PORT') ?: 3306,
            'database' => getenv('DB_DATABASE'),
            'username' => getenv('DB_USERNAME'),
            'password' => getenv('DB_PASSWORD'),
        ]);

        $this->platform = $this->adapter->getPlatform();
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1a_BuildSelectSimple(): void
    {
        $select = new \Laminas\Db\Sql\Select('film');
        $select->where(['film_id' => 1]);
        $sql = $select->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1b_BuildSelectComplex(): void
    {
        $select = new \Laminas\Db\Sql\Select('film');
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
        $insert = new \Laminas\Db\Sql\Insert('actor');
        $insert->values(['first_name' => 'TEST', 'last_name' => 'ACTOR']);
        $sql = $insert->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1d_BuildUpdate(): void
    {
        $update = new \Laminas\Db\Sql\Update('actor');
        $update->set(['first_name' => 'UPDATED']);
        $update->where(['actor_id' => 1]);
        $sql = $update->getSqlString($this->platform);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1e_BuildDelete(): void
    {
        $delete = new \Laminas\Db\Sql\Delete('actor');
        $delete->where(['actor_id' => 1]);
        $sql = $delete->getSqlString($this->platform);
    }
}
