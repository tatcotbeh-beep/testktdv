<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: ../index.php?route=mapping/list' . ($query !== '' ? '&' . $query : ''));
exit;
