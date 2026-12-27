<?php

namespace App\Libraries;

use InvalidArgumentException;

class SellerProductInput
{
    private function number($value): int
    {
        if ((!is_string($value) && !is_int($value))
            || !preg_match('/^(0|[1-9][0-9]{0,9})$/D', (string) $value)
            || (int) $value > 4294967295) {
            throw new InvalidArgumentException('Expected a non-negative whole number.');
        }
        return (int) $value;
    }

    public function parse(array $post): array
    {
        $read = static fn ($key) => is_string($post[$key] ?? null) ? trim($post[$key]) : '';
        $condition = $read('product_condition');
        $type = $read('product_type');
        $price = $read('price');
        $name = $read('name');
        $description = $read('description');

        if (array_intersect(array_keys($post), ['is_featured','store_id','approval_status','color','colors'])) {
            throw new InvalidArgumentException('Unsupported product fields.');
        }
        if (!in_array($condition, ['preloved','ready_stock'], true)
            || !in_array($type, ['single','variant'], true)
            || ($condition === 'preloved' && $type !== 'single')) {
            throw new InvalidArgumentException('Choose a valid condition and type. Preloved requires single.');
        }
        if ($name === '' || mb_strlen($name) > 150 || strlen($description) > 65535
            || !preg_match('/^[0-9]{1,10}(\.[0-9]{1,2})?$/D', $price) || (float) $price <= 0) {
            throw new InvalidArgumentException('Check name, description and positive price (up to two decimals).');
        }

        $variants = [];
        $stock = null;
        if ($type === 'single') {
            if (array_key_exists('variants', $post)) {
                throw new InvalidArgumentException('Single products cannot have sizes.');
            }
            $stock = $this->number($post['stock'] ?? null);
        } else {
            if (array_key_exists('stock', $post) || empty($post['variants']) || !is_array($post['variants'])) {
                throw new InvalidArgumentException('Send size quantities only.');
            }
            $seen = [];
            foreach ($post['variants'] as $row) {
                if (!is_array($row) || count($row) !== 2 || !is_string($row['size'] ?? null)) {
                    throw new InvalidArgumentException('Each variant requires size and quantity only.');
                }
                $size = mb_strtoupper(trim($row['size']));
                if ($size === '' || mb_strlen($size) > 50 || isset($seen[$size])) {
                    throw new InvalidArgumentException('Check empty or duplicate sizes.');
                }
                $seen[$size] = true;
                $variants[] = ['size' => $size, 'quantity' => $this->number($row['quantity'] ?? null)];
            }
        }

        return [[
            'name' => $name, 'description' => $description, 'price' => $price,
            'category_id' => $this->number($post['category_id'] ?? null),
            'product_condition' => $condition, 'product_type' => $type, 'stock' => $stock,
            'is_featured' => 0, 'is_vintage' => (int) ($condition === 'preloved'),
        ], $variants];
    }

    public function parseUpdate(array $post, string $type, array $existing): array
    {
        $allowed = ['name', 'description', 'category_id', 'price', $type === 'single' ? 'stock' : 'variants'];
        if (!in_array($type, ['single', 'variant'], true) || array_diff(array_keys($post), $allowed)) {
            throw new InvalidArgumentException('Unsupported fields for this product.');
        }

        $read = static fn ($key) => is_string($post[$key] ?? null) ? trim($post[$key]) : '';
        $name = $read('name');
        $description = $read('description');
        $price = $read('price');
        if ($name === '' || mb_strlen($name) > 150 || strlen($description) > 65535
            || !preg_match('/^[0-9]{1,10}(\.[0-9]{1,2})?$/D', $price) || (float) $price <= 0) {
            throw new InvalidArgumentException('Check name, description and positive price (up to two decimals).');
        }
        $product = [
            'name' => $name, 'description' => $description, 'price' => $price,
            'category_id' => $this->number($post['category_id'] ?? null),
        ];

        if ($type === 'single') {
            $product['stock'] = $this->number($post['stock'] ?? null);
            return [$product, [], []];
        }

        if (empty($post['variants']) || !is_array($post['variants'])) {
            throw new InvalidArgumentException('Send size quantities.');
        }
        $ids = [];
        $sizes = [];
        foreach ($existing as $row) {
            $ids[(int) $row['id']] = true;
            $sizes[mb_strtoupper(trim($row['size']))] = true;
        }

        $updates = [];
        $inserts = [];
        foreach ($post['variants'] as $row) {
            if (!is_array($row) || count($row) !== 2) {
                throw new InvalidArgumentException('Send id + quantity, or size + quantity.');
            }
            $quantity = $this->number($row['quantity'] ?? null);
            if (array_key_exists('id', $row)) {
                $id = $this->number($row['id']);
                if (!isset($ids[$id]) || isset($updates[$id])) {
                    throw new InvalidArgumentException('Unknown or repeated variant.');
                }
                $updates[$id] = $quantity;
                continue;
            }
            $size = is_string($row['size'] ?? null) ? mb_strtoupper(trim($row['size'])) : '';
            if ($size === '' || mb_strlen($size) > 50 || isset($sizes[$size])) {
                throw new InvalidArgumentException('Check empty or duplicate sizes.');
            }
            $sizes[$size] = true;
            $inserts[] = ['size' => $size, 'quantity' => $quantity];
        }

        return [$product, $updates, $inserts];
    }
}
