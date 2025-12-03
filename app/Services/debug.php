<?php
echo "__DIR__: " . __DIR__ . "<br>";
echo "Looking for: " . __DIR__ . "/google_credentials.json<br>";
echo "Exists? " . (file_exists(__DIR__ . "/google_credentials.json") ? "YES" : "NO");
//untuk cek path secara real-time