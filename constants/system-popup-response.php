<?php
if (!function_exists('umuRenderSystemPopupResponse')) {
    function umuRenderSystemPopupResponse($message, $targetUrl = '', $title = 'System Message', $buttonText = 'Continue', $tone = 'info') {
        $message = trim((string)$message);
        $targetUrl = trim((string)$targetUrl);
        $title = trim((string)$title);
        $buttonText = trim((string)$buttonText);
        $tone = trim((string)$tone);

        if ($title === '') {
            $title = 'System Message';
        }
        if ($buttonText === '') {
            $buttonText = 'Continue';
        }
        if ($tone === '') {
            $tone = 'info';
        }

        $toneMap = array(
            'success' => array('label' => 'Success', 'accent' => '#15803d', 'gradient' => 'linear-gradient(135deg, #15803d 0%, #0f6b31 100%)'),
            'warning' => array('label' => 'Warning', 'accent' => '#b45309', 'gradient' => 'linear-gradient(135deg, #b45309 0%, #92400e 100%)'),
            'danger' => array('label' => 'Attention', 'accent' => '#b91c1c', 'gradient' => 'linear-gradient(135deg, #b91c1c 0%, #8f1025 100%)'),
            'info' => array('label' => 'Notice', 'accent' => '#2563eb', 'gradient' => 'linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%)'),
        );
        $theme = isset($toneMap[$tone]) ? $toneMap[$tone] : $toneMap['info'];

        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        $safeButton = htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8');
        $safeTarget = htmlspecialchars($targetUrl, ENT_QUOTES, 'UTF-8');
        $bodyClass = 'popup-tone-' . preg_replace('/[^a-z0-9_-]/i', '', $tone);
        $jsonTarget = json_encode($targetUrl);
        $redirectScript = $targetUrl !== ''
            ? "setTimeout(function(){window.location.href = $jsonTarget;}, 3500);"
            : '';

        echo '<!DOCTYPE html>';
        echo '<html lang="en">';
        echo '<head>';
        echo '  <meta charset="utf-8">';
        echo '  <meta name="viewport" content="width=device-width, initial-scale=1">';
        echo '  <title>' . $safeTitle . '</title>';
        echo '  <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />';
        echo '  <link rel="stylesheet" href="css/system-popups.css?v=20260527a">';
        echo '</head>';
        echo '<body class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '">';
        echo '<div class="umu-alert-overlay" role="presentation">';
        echo '  <div class="umu-alert-dialog" role="dialog" aria-modal="true" aria-labelledby="umu-popup-title">';
        echo '    <div class="umu-alert-header" style="background:' . $theme['gradient'] . ';">';
        echo '      <h3 class="umu-alert-title" id="umu-popup-title">' . $safeTitle . '</h3>';
        echo '    </div>';
        echo '    <div class="umu-alert-body">' . $safeMessage . '</div>';
        echo '    <div class="umu-alert-actions">';
        echo '      <button type="button" class="umu-alert-ok" data-target="' . $safeTarget . '">' . $safeButton . '</button>';
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
        echo '<script>';
        echo '(function(){';
        echo 'var button = document.querySelector(".umu-alert-ok");';
        echo 'if (button) {';
        echo '  button.addEventListener("click", function(){';
        echo '    var target = button.getAttribute("data-target");';
        echo '    if (target) { window.location.href = target; }';
        echo '  });';
        echo '}';
        if ($redirectScript !== '') {
            echo $redirectScript;
        }
        echo '})();';
        echo '</script>';
        echo '</body>';
        echo '</html>';
        exit;
    }
}
