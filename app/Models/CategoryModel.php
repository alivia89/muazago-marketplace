<?php

namespace App\Models;

/** Kategori untuk tampilan pembeli: menu header, beranda, dan filter katalog. */
class CategoryModel
{
    // Gambar dipilih dari kata di nama kategori, yang pertama cocok dipakai. [pola, ikon menu, gambar beranda]
    private const PICTURES = [
        ['/hoodie|sweat/i', 'coat.svg', 'hoodies-sweaters.png'],
        ['/jacket|coat|outerwear/i', 'jacket.svg', 'jackets-outerwear.png'],
        ['/\bshorts?\b/i', 'shorts.svg', 'shorts.png'],
        ['/jeans?\b|denim/i', 'shorts.svg', 'jeans-denim.png'],
        ['/\bpants?\b|trouser/i', 'shorts.svg', 'pants-trousers.png'],
        ['/dress|skirt|frock/i', 'dress.svg', 'dresses-skirts.png'],
        ['/sport|active/i', 'tee.svg', 'activewear-sport.png'],
        ['/\bt-?shirts?\b|\btees?\b|\btops?\b/i', 'tee.svg', 'tshirts-tops.png'],
        ['/shirt/i', 'tee.svg', 'shirts.png'],
    ];

    /** Semua kategori urut nama, termasuk yang belum ada produknya. */
    public static function menu(): array
    {
        $rows = db_connect()->table('categories')->select('name')->orderBy('name', 'ASC')->get()->getResultArray();

        return array_map(static function (array $row): array {
            $picture = ['', 'tee.svg', 'other-apparel.png'];
            foreach (self::PICTURES as $option) {
                if (preg_match($option[0], $row['name'])) {
                    $picture = $option;
                    break;
                }
            }

            return [
                'name'  => $row['name'],
                'slug'  => self::slug($row['name']),
                'icon'  => $picture[1],
                'image' => $picture[2],
            ];
        }, $rows);
    }

    /** Nama kategori menjadi bentuk yang dipakai di ?category=. */
    public static function slug(string $name): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name))), '-');
    }
}
