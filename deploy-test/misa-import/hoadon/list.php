<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
$target = '../index.php?route=hoadon/list' . ($query !== '' ? '&' . $query : '');
header('Location: ' . $target);
exit;
