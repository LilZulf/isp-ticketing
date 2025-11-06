<?php

use Illuminate\Support\Facades\Schema;

if (!function_exists('validateFieldsAndSort')) {

    function validateFieldsAndSort(
        string $table,
        $fields = ['*'],
        ?string $sort_by = null,
        string $sort_order = 'asc',
        ?string $search_field = null
    ): array {
        // 1️⃣ Ubah fields string → array
        if (is_string($fields)) {
            $fields = explode(',', $fields);
        }

        // 2️⃣ Validasi tipe
        if (!is_array($fields)) {
            throw new InvalidArgumentException('Parameter "fields" harus berupa array atau string yang dipisahkan dengan koma.');
        }

        // 3️⃣ Bersihkan spasi & kosong
        $fields = array_map('trim', $fields);
        $fields = array_filter($fields, fn($f) => $f !== '');

        // 4️⃣ Ambil kolom valid dari tabel
        $validColumns = Schema::getColumnListing($table);

        // 5️⃣ Validasi field
        $invalidFields = array_diff($fields, $validColumns);

        // 6️⃣ Validasi sort_by (kalau ada)
        if ($sort_by && !in_array($sort_by, $validColumns)) {
            throw new InvalidArgumentException('Parameter "sort_by" tidak valid: ' . $sort_by);
        }

        // ✅ 6.1️⃣ Validasi search_field (kalau ada)
        if ($search_field && !in_array($search_field, $validColumns)) {
            throw new InvalidArgumentException('Parameter "search_field" tidak valid: ' . $search_field);
        }

        // 7️⃣ Validasi sort_order
        $sort_order = strtolower($sort_order);
        if (!in_array($sort_order, ['asc', 'desc'])) {
            throw new InvalidArgumentException('Parameter "sort_order" harus bernilai "asc" atau "desc".');
        }

        // 8️⃣ Kalau ada kolom invalid
        if (count($invalidFields) > 0 && !in_array('*', $fields)) {
            throw new InvalidArgumentException(
                'Beberapa field tidak valid: ' . implode(', ', array_values($invalidFields))
            );
        }

        // 9️⃣ Kalau fields kosong → fallback semua kolom
        if (empty($fields)) {
            $fields = ['*'];
        }

        // ✅ Return hasil normalisasi
        return [$fields, $sort_by, $sort_order, $search_field];
    }

}
