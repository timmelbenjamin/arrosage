<?php
$userAgent = $_SERVER['HTTP_USER_AGENT'];

$isMobile = preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $userAgent);

$isTablet = preg_match('/tablet|ipad|playbook|silk/i', $userAgent);

$isModernIPad = (strpos($userAgent, 'Macintosh') !== false && isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'mobile') !== false) || (strpos($userAgent, 'Macintosh') !== false && $_SERVER['HTTP_MAX_TOUCH_POINTS'] ?? 0 > 1);

if ($isMobile || $isTablet || $isModernIPad) {
    header('Location: /mobile/public');
    exit;
} else {
    header('Location: /desktop/public/admin/');
    exit;
}