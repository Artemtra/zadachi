<?php

namespace App\Factories;

use App\Interfaces\ProductFactoryInterface;
use App\Models\Product;
use Michelf\MarkdownExtra;

class ProductFactory implements ProductFactoryInterface
{

    public function create(array $data): Product
    {
        return new Product(
            (int)($data['id']),
            (string)($data['title']),
            (string)($data['description']),
            (string)($data['cover_image']),
            (string)(MarkdownExtra::defaultTransform($data['content'])),
            (string)($data['category'] ?? ''),
            (string)($data['filename'] ?? '')
        );
    }
}