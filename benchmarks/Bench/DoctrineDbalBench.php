<?php

declare(strict_types=1);

namespace Benchpress\Bench;

use Benchpress\AbstractBench;
use PhpBench\Attributes as Bench;

class DoctrineDbalBench extends AbstractBench implements SqlBenchInterface
{
    private \Doctrine\DBAL\Connection $connection;

    protected function getSubjectKey(): string
    {
        return 'doctrine-dbal';
    }

    protected function init(): void
    {
        $this->connection = \Doctrine\DBAL\DriverManager::getConnection([
            'driver'   => getenv('DB_DRIVER') ?: 'pdo_mysql',
            'host'     => getenv('DB_HOST'),
            'port'     => (int) (getenv('DB_PORT') ?: 3306),
            'dbname'   => getenv('DB_DATABASE'),
            'user'     => getenv('DB_USERNAME'),
            'password' => getenv('DB_PASSWORD'),
        ]);
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1a_BuildSelectSimple(): void
    {
        $qb = $this->connection->createQueryBuilder();
        $qb->select('*')
            ->from('film')
            ->where('film_id = :film_id')
            ->setParameter('film_id', 1);
        $sql = $qb->getSQL();
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1b_BuildSelectComplex(): void
    {
        $qb = $this->connection->createQueryBuilder();
        $qb->select('film.*')
            ->from('film')
            ->innerJoin('film', 'film_actor', 'film_actor', 'film.film_id = film_actor.film_id')
            ->innerJoin('film_actor', 'actor', 'actor', 'film_actor.actor_id = actor.actor_id')
            ->addSelect('actor.first_name', 'actor.last_name')
            ->where('film.rating = :rating')
            ->orderBy('film.title', 'ASC')
            ->setMaxResults(10)
            ->setParameter('rating', 'PG');
        $sql = $qb->getSQL();
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1c_BuildInsert(): void
    {
        $qb = $this->connection->createQueryBuilder();
        $qb->insert('actor')
            ->setValue('first_name', ':first_name')
            ->setValue('last_name', ':last_name')
            ->setParameter('first_name', 'TEST')
            ->setParameter('last_name', 'ACTOR');
        $sql = $qb->getSQL();
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1d_BuildUpdate(): void
    {
        $qb = $this->connection->createQueryBuilder();
        $qb->update('actor')
            ->set('first_name', ':first_name')
            ->where('actor_id = :actor_id')
            ->setParameter('first_name', 'UPDATED')
            ->setParameter('actor_id', 1);
        $sql = $qb->getSQL();
    }

    #[Bench\Warmup(2)]
    #[Bench\Revs(2000)]
    #[Bench\Iterations(25)]
    public function bench1e_BuildDelete(): void
    {
        $qb = $this->connection->createQueryBuilder();
        $qb->delete('actor')
            ->where('actor_id = :actor_id')
            ->setParameter('actor_id', 1);
        $sql = $qb->getSQL();
    }
}
