<?php

// Tujuan pembayaran sewa (simulasi, tanpa payment gateway). Ganti dengan data asli.
return [
    'account_name' => 'Dinas Pariwisata Daerah',
    'qris_merchant' => 'Dinas Pariwisata Daerah',

    'channels' => [
        'bank_transfer' => ['BCA' => '1234567890', 'Mandiri' => '1300012345678', 'BRI' => '012301000123456', 'BNI' => '0123456789'],
        'ewallet' => ['GoPay' => '081200001111', 'OVO' => '081200001111', 'DANA' => '081200001111', 'ShopeePay' => '081200001111'],
    ],
];