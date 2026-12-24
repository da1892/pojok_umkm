<?php

namespace App\Models\Statistik;

use Illuminate\Database\Eloquent\Model;

abstract class StatistikModel extends Model
{
    public $timestamps = false;

    protected string $statistikTable = '';

    public function getTable(): string
    {
        $base = $this->statistikTable ?: parent::getTable();

        if (str_contains($base, '.')) {
            return $base;
        }

        if ($this->getConnection()->getDriverName() === 'pgsql') {
            return 'statistik.' . $base;
        }

        return $base;
    }
}
