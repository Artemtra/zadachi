<?php

namespace App\Interfaces;

use App\Models\Product;

interface ProductFactoryInterface
{
    public function create(array $data): Product;
}