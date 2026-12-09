<?php

namespace App\Support;

use App\Models\Pelanggan;
use Carbon\CarbonInterface;

class CustomerActivity
{
    public function __construct(
        public ?Pelanggan $pelanggan,
        public string $aktivitas,
        public ?CarbonInterface $created_at
    ) {}
}
