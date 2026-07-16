<?php

if (!function_exists('umuAppBaseUrl')) {
    function umuAppBaseUrl() {
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'intern.umu.ac.ug';
        $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
        $scheme = $https ? 'https' : 'http';

        $scriptDir = isset($_SERVER['SCRIPT_NAME']) ? dirname($_SERVER['SCRIPT_NAME']) : '';
        $scriptDir = str_replace('\\', '/', (string) $scriptDir);
        if ($scriptDir === '/' || $scriptDir === '.') {
            $scriptDir = '';
        }

        // When called from import handlers (e.g. /Intern/imports/studentadd.php),
        // links must still target the app root (/Intern), not /Intern/imports.
        if ($scriptDir !== '' && substr($scriptDir, -8) === '/imports') {
            $scriptDir = substr($scriptDir, 0, -8);
            if ($scriptDir === '/' || $scriptDir === '.') {
                $scriptDir = '';
            }
        }

        return $scheme.'://'.$host.$scriptDir;
    }
}

if (!function_exists('umuBuildEmailTemplate')) {
    function umuBuildEmailTemplate($title, $introHtml, $detailRows = array(), $actionText = '', $actionUrl = '', $footerHtml = '') {
        $safeTitle = htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8');
        $safeActionText = htmlspecialchars((string) $actionText, ENT_QUOTES, 'UTF-8');
        $safeActionUrl = htmlspecialchars((string) $actionUrl, ENT_QUOTES, 'UTF-8');

        $rowsHtml = '';
        foreach ($detailRows as $label => $value) {
            $safeLabel = htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8');
            $safeValue = nl2br(htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'));
            $rowsHtml .= '<tr><td style="padding:10px 14px;background:#f8fafc;border-bottom:1px solid #e2e8f0;width:36%;font-weight:600;color:#334155;">'.$safeLabel.'</td><td style="padding:10px 14px;background:#ffffff;border-bottom:1px solid #e2e8f0;color:#0f172a;">'.$safeValue.'</td></tr>';
        }

        $buttonHtml = '';
        if ($actionText !== '' && $actionUrl !== '') {
            $buttonHtml = '<p style="margin:24px 0 8px;"><a href="'.$safeActionUrl.'" style="display:inline-block;background:#c41e3a;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:700;">'.$safeActionText.'</a></p>';
            $buttonHtml .= '<p style="margin:0;color:#64748b;font-size:12px;">If the button does not work, copy and paste this URL: '.$safeActionUrl.'</p>';
        }

        $footerBlock = $footerHtml;
        if ($footerBlock === '') {
            $footerBlock = '<p style="margin:0;">Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>';
        }

        return '<!DOCTYPE html><html><body style="margin:0;padding:0;background:#f1f5f9;font-family:Segoe UI,Arial,sans-serif;color:#0f172a;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f1f5f9;padding:24px 12px;"><tr><td align="center"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;"><tr><td style="background:#c41e3a;color:#ffffff;padding:18px 22px;"><h2 style="margin:0;font-size:20px;font-weight:700;">'.$safeTitle.'</h2></td></tr><tr><td style="padding:22px;line-height:1.6;font-size:15px;">'.$introHtml.'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-top:16px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">'.$rowsHtml.'</table>'.$buttonHtml.'</td></tr><tr><td style="padding:18px 22px;background:#f8fafc;color:#475569;font-size:13px;line-height:1.5;">'.$footerBlock.'</td></tr></table></td></tr></table></body></html>';
    }
}
