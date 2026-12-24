<?php
// 비밀값과 서버별 값은 inc/.env 에 둔다. 형식은 .env.example 참고. (inc/.htaccess 가 외부 접근을 막습니다)
$envFile = __DIR__ . '/.env';
$env = is_readable($envFile) ? (parse_ini_file($envFile, false, INI_SCANNER_RAW) ?: []) : [];
if (!$env) {
    error_log('[ERP] inc/.env 를 읽을 수 없습니다. inc/.env.example 을 복사해 값을 채우세요.');
}

return [
    'db' => [
        'host'    => $env['DB_HOST'] ?? 'localhost',
        'name'    => $env['DB_NAME'] ?? '',
        'user'    => $env['DB_USER'] ?? '',
        'pass'    => $env['DB_PASS'] ?? '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'        => 'TireERP',
        'timezone'    => 'Asia/Seoul',
        'debug'       => false,               // 첫 실행에서 오류 확인 시에만 true
        'install_key' => $env['INSTALL_KEY'] ?? '', // install.php 실행용, 8자 이상
    ],
    'company' => [                              // 거래명세서 인쇄에 사용 (사업자번호는 직접 확인)
        'name'    => '타이어탑',
        'biz_no'  => '394-88-00126',
        'ceo'     => '',
        'address' => '',
        'tel'     => '',
    ],
];
