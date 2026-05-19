<?php
$hash = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$passwords = ['demo', 'admin', 'password', '123456', 'admin123', 'demo123', 'fuelmind', 'test', 'admin1234', 'passer', '12345678', 'azerty', 'admin@fuelmind.local', 'admin'];
foreach ($passwords as $p) {
    if (password_verify($p, $hash)) {
        echo "FOUND: $p\n";
        exit;
    }
}
echo "NOT FOUND\n";
