<?php

namespace App\Support;

class HarnessSizeGuide
{
    /**
     * @param  list<string>  $sizes  Taglie attive sul prodotto (es. XS, S, M, L)
     * @return array{rows: list<array<string, string>>, guideRows: list<array<string, string>>, active: bool, maxChest: float}
     */
    public static function build(array $sizes = []): array
    {
        $catalog = trans('front.pdp_harness_size_guide');
        if (! is_array($catalog)) {
            $catalog = [];
        }

        $order = ['XS', 'S', 'M', 'L'];
        $selected = array_values(array_filter(
            array_map('strval', $sizes),
            fn ($s) => $s !== ''
        ));

        $sizeList = $selected !== []
            ? array_values(array_filter($order, fn ($sz) => in_array($sz, $selected, true)))
            : array_values(array_filter($order, fn ($sz) => isset($catalog[$sz])));

        $guideRows = [];
        foreach ($sizeList as $sz) {
            if (! isset($catalog[$sz]) || ! is_array($catalog[$sz])) {
                continue;
            }
            $guideRows[] = array_merge(['size' => $sz], $catalog[$sz]);
        }

        return [
            'rows' => $guideRows,
            'guideRows' => $guideRows,
            'active' => $guideRows !== [],
            'maxChest' => 1.0,
        ];
    }
}