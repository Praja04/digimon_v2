<?php

return [
    'enabled'  => env('PRINTER_ENABLED', true),
    'mode'     => env('PRINTER_MODE', 'windows'), // 'windows' or 'network'
    'protocol' => env('PRINTER_PROTOCOL', 'tspl'), // 'tspl' or 'escpos'
    'name'     => env('PRINTER_NAME', 'Thermal kassen'),
    'ip'       => env('PRINTER_IP', '127.0.0.1'),
    'port'     => (int) env('PRINTER_PORT', 9100),
];
