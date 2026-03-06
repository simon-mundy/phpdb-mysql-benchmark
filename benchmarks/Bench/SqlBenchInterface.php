<?php

declare(strict_types=1);

namespace Benchpress\Bench;

interface SqlBenchInterface
{
    public function bench1a_BuildSelectSimple(): void;

    public function bench1b_BuildSelectComplex(): void;

    public function bench1c_BuildInsert(): void;

    public function bench1d_BuildUpdate(): void;

    public function bench1e_BuildDelete(): void;
}
