<?php

return [
    'accepted' => ':attribute harus disetujui.',
    'after_or_equal' => ':attribute harus berupa tanggal setelah atau sama dengan :date.',
    'array' => ':attribute harus berupa array.',
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => ['numeric' => ':attribute tidak boleh lebih dari :max.', 'string' => ':attribute tidak boleh lebih dari :max karakter.', 'array' => ':attribute tidak boleh lebih dari :max item.'],
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.', 'array' => ':attribute minimal :min item.'],
    'numeric' => ':attribute harus berupa angka.',
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah dipakai.',
    'custom' => [],
    'attributes' => [
        'email' => 'Email', 'password' => 'Password', 'current_password' => 'Password lama', 'name' => 'Nama', 'sku' => 'SKU',
        'category' => 'Kategori', 'unit' => 'Satuan', 'min_stock' => 'Stok minimum', 'reorder_qty' => 'Jumlah pesan ulang',
        'buy_price' => 'Harga beli', 'sell_price' => 'Harga jual', 'qty' => 'Jumlah', 'expires_at' => 'Tanggal kedaluwarsa',
        'product_id' => 'Produk', 'supplier_id' => 'Supplier', 'type' => 'Jenis', 'scope' => 'Cakupan', 'role' => 'Peran',
        'initial_qty' => 'Stok awal', 'initial_expires_at' => 'ED stok awal', 'note' => 'Catatan', 'text' => 'Perintah',
    ],
];
