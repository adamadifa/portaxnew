<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function isPusatUser(): bool
    {
        $userBranch = auth()->user()->kode_cabang ?? 'PST';

        return $userBranch === 'PST' || $userBranch === '';
    }

    protected function scopedCabang(?string $requestedCabang = null): ?string
    {
        if (! $this->isPusatUser()) {
            return auth()->user()->kode_cabang;
        }

        return $requestedCabang ?: null;
    }
}
