<?php
/**
 * Thông tin đăng nhập. Đổi mật khẩu trước khi triển khai production.
 * Có thể ghi đè bằng biến môi trường MISA_AUTH_USER / MISA_AUTH_PASS.
 */
define('AUTH_USERNAME', getenv('MISA_AUTH_USER') ?: 'admin');
define('AUTH_PASSWORD', getenv('MISA_AUTH_PASS') ?: 'admin123');
