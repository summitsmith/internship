<?php
$username = isset($_SESSION['username']) ? trim((string)$_SESSION['username']) : 'User';
$designation = isset($_SESSION['designation']) ? trim((string)$_SESSION['designation']) : 'user';
$roleDisplay = ucwords(str_replace(array('_', '-'), ' ', $designation));
$avatar = strtoupper(substr($username, 0, 1));
$showMenuToggle = isset($showMenuToggle) ? (bool)$showMenuToggle : false;
if (empty($_SESSION['chat_csrf_token'])) {
    try {
        $_SESSION['chat_csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        $_SESSION['chat_csrf_token'] = hash('sha256', session_id().microtime(true).mt_rand());
    }
}
$chatCsrfToken = (string)$_SESSION['chat_csrf_token'];
?>

<div class="app-topbar app-topbar-shared">
    <div class="app-topbar-left">
        <?php if ($showMenuToggle) { ?>
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle menu">
            <i class="fa fa-bars"></i>
        </button>
        <?php } ?>

        <div class="topbar-logo-wrap">
            <img src="assets/images/topbar-logo.png" alt="UMU Logo" class="topbar-logo" onerror="this.src='assets/images/logo.png'">
        </div>

        <div class="brand">
            <span class="brand-title">Uganda Martyrs University</span>
            <span class="brand-subtitle">Department of Computer Science and Information Systems</span>
        </div>
    </div>

    <div class="app-topbar-right">
        <a class="help-link" href="mailto:internship@umu.ac.ug">Help: internship@umu.ac.ug</a>

        <div class="topbar-user-pill" title="<?php echo htmlspecialchars($roleDisplay); ?>">
            <span class="topbar-user-avatar"><?php echo htmlspecialchars($avatar); ?></span>
            <span class="topbar-user-name"><?php echo htmlspecialchars($username); ?></span>
        </div>

        <a class="topbar-logout" href="logout.php" title="Logout">
            <i class="fa fa-sign-out"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<button class="floating-chat-trigger" id="floatingChatTrigger" type="button" aria-label="Open chat">
    <i class="fa fa-comments"></i>
    <span class="floating-chat-trigger-badge" id="floatingChatTriggerBadge" hidden>0</span>
</button>

<section class="floating-chat-panel" id="floatingChatPanel" aria-hidden="true">
    <div class="floating-chat-header">
        <div>
            <strong>Chats</strong>
            <div class="floating-chat-subtitle">Search or start a new chat</div>
        </div>
        <button class="floating-chat-close" id="floatingChatClose" type="button" aria-label="Close chat">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <div class="floating-chat-unread-panel" id="floatingChatUnreadPanel">
        <div class="floating-chat-unread-title">Conversations</div>
        <div class="floating-chat-unread-list" id="floatingChatUnreadList"></div>
    </div>

    <div class="floating-chat-toolbar">
        <input type="text" id="floatingChatSearch" class="floating-chat-search" placeholder="Search or start a new chat">
        <div class="floating-chat-search-results" id="floatingChatSearchResults"></div>
        <select id="floatingChatUserSelect" class="floating-chat-select">
            <option value="">Select user</option>
        </select>
    </div>

    <div class="floating-chat-user-meta" id="floatingChatUserMeta">Choose a user to start chatting.</div>
    <div class="floating-chat-thread" id="floatingChatThread"></div>

    <form class="floating-chat-form" id="floatingChatForm">
        <textarea id="floatingChatMessage" class="floating-chat-textarea" placeholder="Type your message" maxlength="4000"></textarea>
        <div class="floating-chat-actions">
            <span class="floating-chat-status" id="floatingChatStatus"></span>
            <button type="submit" class="floating-chat-send">Send</button>
        </div>
    </form>
</section>

<style>
.app-topbar-shared {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 14px;
    min-height: 70px;
    background: #c41f1f;
}

.app-topbar-shared .app-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.app-topbar-shared .topbar-logo-wrap {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px;
    overflow: hidden;
    flex-shrink: 0;
}

.app-topbar-shared .topbar-logo {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.app-topbar-shared .brand {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.app-topbar-shared .brand-title {
    color: #ffffff;
    font-weight: 800;
    font-size: 18px;
    line-height: 1.2;
}

.app-topbar-shared .brand-subtitle {
    color: rgba(255, 255, 255, 0.92);
    font-size: 12px;
    margin-top: 2px;
}

.app-topbar-shared .app-topbar-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.app-topbar-shared .help-link {
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    text-decoration: underline;
}

.app-topbar-shared .topbar-user-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 20px;
    padding: 5px 10px;
}

.app-topbar-shared .topbar-user-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.28);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}

.app-topbar-shared .topbar-user-name {
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.app-topbar-shared .topbar-logout {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 18px;
    color: #ffffff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 10px;
}

.app-topbar-shared .topbar-logout:hover {
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.35);
    background: rgba(255, 255, 255, 0.2);
}

.header .app-topbar-shared {
    height: 70px;
    padding: 0 18px;
}

.header .app-topbar-shared .menu-toggle {
    background: none;
    border: 0;
    color: #ffffff;
    font-size: 20px;
    cursor: pointer;
    padding: 0;
    margin-right: 2px;
}

@media (max-width: 992px) {
    .app-topbar-shared .brand-subtitle {
        display: none;
    }

    .app-topbar-shared .help-link {
        display: none;
    }
}

.floating-chat-trigger {
    position: fixed;
    right: 18px;
    bottom: 18px;
    width: 58px;
    height: 58px;
    border: none;
    border-radius: 50%;
    background: linear-gradient(135deg, #c41f1f, #8b0e15);
    color: #ffffff;
    font-size: 22px;
    box-shadow: 0 12px 24px rgba(139, 14, 21, 0.35);
    cursor: pointer;
    z-index: 1500;
}

.floating-chat-trigger-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 22px;
    height: 22px;
    padding: 0 6px;
    border-radius: 999px;
    background: #0f172a;
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 12px rgba(15, 23, 42, 0.25);
}

.floating-chat-panel {
    position: fixed;
    right: 18px;
    bottom: 88px;
    width: min(390px, calc(100vw - 24px));
    height: min(620px, calc(100vh - 120px));
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 18px 48px rgba(15, 23, 42, 0.22);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 1500;
}

.floating-chat-panel.is-open {
    display: flex;
}

.floating-chat-header {
    padding: 14px 16px;
    background: linear-gradient(135deg, #c41f1f, #8b0e15);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.floating-chat-subtitle {
    font-size: 12px;
    opacity: 0.9;
    margin-top: 2px;
}

.floating-chat-close {
    border: none;
    background: transparent;
    color: #ffffff;
    font-size: 18px;
    cursor: pointer;
}

.floating-chat-toolbar {
    padding: 12px;
    border-bottom: 1px solid #edf2f7;
    display: grid;
    gap: 8px;
}

.floating-chat-search,
.floating-chat-select,
.floating-chat-textarea {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 14px;
}

.floating-chat-user-meta {
    padding: 0 12px 10px;
    font-size: 12px;
    color: #64748b;
    border-bottom: 1px solid #edf2f7;
}

.floating-chat-unread-panel {
    padding: 10px 12px;
    border-bottom: 1px solid #edf2f7;
    background: #f8fafc;
}

.floating-chat-unread-title {
    font-size: 12px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.floating-chat-unread-list {
    display: grid;
    gap: 8px;
    max-height: 180px;
    overflow-y: auto;
}

.floating-chat-unread-item {
    width: 100%;
    border: 1px solid #dbe3ef;
    border-radius: 12px;
    background: #ffffff;
    padding: 10px 12px;
    text-align: left;
    cursor: pointer;
}

.floating-chat-unread-item:hover,
.floating-chat-unread-item:focus {
    border-color: #bfdbfe;
    background: #eff6ff;
}

.floating-chat-unread-main {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.floating-chat-unread-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    flex: 0 0 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #c41f1f, #8b0e15);
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
}

.floating-chat-unread-content {
    flex: 1 1 auto;
    min-width: 0;
}

.floating-chat-unread-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.floating-chat-unread-name {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    min-width: 0;
}

.floating-chat-unread-time {
    font-size: 11px;
    color: #64748b;
    white-space: nowrap;
}

.floating-chat-unread-preview {
    margin-top: 4px;
    font-size: 12px;
    color: #475569;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.floating-chat-search-results {
    display: none;
    max-height: 160px;
    overflow-y: auto;
    border: 1px solid #dbe3ef;
    border-radius: 10px;
    background: #ffffff;
}

.floating-chat-search-results.has-results {
    display: block;
}

.floating-chat-search-item {
    width: 100%;
    border: none;
    background: #ffffff;
    text-align: left;
    padding: 10px 12px;
    cursor: pointer;
    border-bottom: 1px solid #edf2f7;
}

.floating-chat-search-item:last-child {
    border-bottom: none;
}

.floating-chat-search-item:hover,
.floating-chat-search-item:focus {
    background: #eff6ff;
}

.floating-chat-search-name {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
}

.floating-chat-search-meta {
    display: block;
    margin-top: 2px;
    font-size: 12px;
    color: #64748b;
}

.floating-chat-unread-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    margin-left: 8px;
    border-radius: 999px;
    background: #c41f1f;
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
}

.floating-chat-thread {
    flex: 1 1 auto;
    overflow-y: auto;
    padding: 12px;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.floating-chat-placeholder {
    color: #64748b;
    font-size: 13px;
    text-align: center;
    margin-top: 20px;
}

.floating-chat-bubble {
    max-width: 82%;
    padding: 10px 12px;
    border-radius: 14px;
    font-size: 13px;
    line-height: 1.45;
    white-space: pre-wrap;
    word-break: break-word;
}

.floating-chat-bubble.is-mine {
    align-self: flex-end;
    background: #dbeafe;
    color: #1e3a8a;
    border-bottom-right-radius: 6px;
}

.floating-chat-bubble.is-other {
    align-self: flex-start;
    background: #ffffff;
    color: #1f2937;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 6px;
}

.floating-chat-time {
    display: block;
    margin-top: 6px;
    font-size: 11px;
    opacity: 0.7;
}

.floating-chat-form {
    border-top: 1px solid #edf2f7;
    padding: 12px;
    background: #ffffff;
}

.floating-chat-textarea {
    min-height: 76px;
    resize: vertical;
}

.floating-chat-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 10px;
}

.floating-chat-status {
    font-size: 12px;
    color: #64748b;
}

.floating-chat-send {
    border: none;
    background: #1d4ed8;
    color: #ffffff;
    border-radius: 10px;
    padding: 10px 16px;
    font-weight: 700;
    cursor: pointer;
}

.floating-chat-send:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

@media (max-width: 640px) {
    .floating-chat-trigger {
        right: 14px;
        bottom: 14px;
    }

    .floating-chat-panel {
        right: 12px;
        bottom: 82px;
        width: calc(100vw - 24px);
    }
}

/* WhatsApp-like layout overrides */
.floating-chat-panel {
    width: min(1120px, calc(100vw - 24px));
    height: min(760px, calc(100vh - 100px));
    background: #0b141a;
    border: 1px solid #22313a;
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.45);
    display: none;
    grid-template-columns: minmax(320px, 36%) 1fr;
    grid-template-rows: auto auto 1fr auto;
    grid-template-areas:
        "header header"
        "toolbar meta"
        "conversations thread"
        "conversations form";
}

.floating-chat-panel.is-open {
    display: grid;
}

.floating-chat-header {
    grid-area: header;
    background: #202c33;
    color: #e9edef;
}

.floating-chat-subtitle {
    color: #8696a0;
    opacity: 1;
}

.floating-chat-close {
    color: #e9edef;
}

.floating-chat-toolbar {
    grid-area: toolbar;
    border-bottom: 1px solid #24333d;
    border-right: 1px solid #24333d;
    background: #111b21;
}

.floating-chat-search,
.floating-chat-textarea,
.floating-chat-select {
    border: 1px solid #2a3942;
    background: #202c33;
    color: #e9edef;
    border-radius: 8px;
}

.floating-chat-search::placeholder,
.floating-chat-textarea::placeholder {
    color: #8696a0;
}

.floating-chat-select {
    display: none;
}

.floating-chat-unread-panel {
    grid-area: conversations;
    border-bottom: 0;
    border-right: 1px solid #24333d;
    background: #111b21;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.floating-chat-unread-title {
    color: #d1d7db;
    margin-bottom: 10px;
}

.floating-chat-unread-list {
    flex: 1 1 auto;
    max-height: none;
    overflow-y: auto;
    padding-right: 2px;
}

.floating-chat-unread-item {
    border: none;
    border-bottom: 1px solid #24333d;
    border-radius: 0;
    background: transparent;
    color: #e9edef;
    padding: 12px 10px;
}

.floating-chat-unread-item:hover,
.floating-chat-unread-item:focus,
.floating-chat-unread-item.is-active {
    background: #202c33;
}

.floating-chat-unread-avatar {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    background: linear-gradient(135deg, #25d366, #128c7e);
    color: #07251e;
}

.floating-chat-unread-name {
    color: #e9edef;
}

.floating-chat-unread-time,
.floating-chat-unread-preview {
    color: #8696a0;
}

.floating-chat-unread-badge {
    background: #25d366;
    color: #07251e;
}

.floating-chat-user-meta {
    grid-area: meta;
    border-bottom: 1px solid #24333d;
    background: #202c33;
    color: #8696a0;
    padding: 12px 14px;
}

.floating-chat-thread {
    grid-area: thread;
    position: relative;
    background-color: #0b141a;
    background-image:
        linear-gradient(rgba(11, 20, 26, 0.93), rgba(11, 20, 26, 0.93)),
        url('assets/images/logo.png');
    background-repeat: repeat;
    background-size: auto, 120px 120px;
    background-position: center, 0 0;
    padding: 16px;
    gap: 10px;
}

.floating-chat-thread > * {
    position: relative;
    z-index: 1;
}

.floating-chat-bubble.is-mine {
    background: #005c4b;
    color: #e9edef;
}

.floating-chat-bubble.is-other {
    background: #202c33;
    border: none;
    color: #e9edef;
}

.floating-chat-time {
    color: #8696a0;
    opacity: 1;
}

.floating-chat-message-meta {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    margin-top: 6px;
}

.floating-chat-status-ticks {
    display: inline-flex;
    align-items: center;
    gap: 0;
    color: #9caeb8;
    font-size: 10px;
    line-height: 1;
}

.floating-chat-status-ticks i + i {
    margin-left: -2px;
}

.floating-chat-status-ticks.is-sent {
    color: #9caeb8;
}

.floating-chat-status-ticks.is-read {
    color: #53bdeb;
}

.floating-chat-form {
    grid-area: form;
    border-top: 1px solid #24333d;
    background: #202c33;
}

.floating-chat-status {
    color: #8696a0;
}

.floating-chat-send {
    background: #25d366;
    color: #07251e;
}

@media (max-width: 900px) {
    .floating-chat-panel {
        grid-template-columns: 1fr;
        grid-template-rows: auto auto auto 1fr auto;
        grid-template-areas:
            "header"
            "toolbar"
            "conversations"
            "thread"
            "form";
    }

    .floating-chat-toolbar,
    .floating-chat-unread-panel {
        border-right: 0;
    }

    .floating-chat-unread-panel {
        max-height: 42%;
    }
}
</style>

<script>
(function () {
    var trigger = document.getElementById('floatingChatTrigger');
    var panel = document.getElementById('floatingChatPanel');
    var closeBtn = document.getElementById('floatingChatClose');
    var userSelect = document.getElementById('floatingChatUserSelect');
    var searchInput = document.getElementById('floatingChatSearch');
    var searchResults = document.getElementById('floatingChatSearchResults');
    var triggerBadge = document.getElementById('floatingChatTriggerBadge');
    var unreadPanel = document.getElementById('floatingChatUnreadPanel');
    var unreadList = document.getElementById('floatingChatUnreadList');
    var thread = document.getElementById('floatingChatThread');
    var form = document.getElementById('floatingChatForm');
    var messageInput = document.getElementById('floatingChatMessage');
    var statusNode = document.getElementById('floatingChatStatus');
    var userMeta = document.getElementById('floatingChatUserMeta');
    var chatCsrfToken = '<?php echo htmlspecialchars($chatCsrfToken, ENT_QUOTES, 'UTF-8'); ?>';
    var users = [];
    var selectedUserId = '';
    var unreadRefreshTimer = null;
    var sseSource = null;
    var sseLastId = 0;

    if (!trigger || !panel) {
        return;
    }

    function setStatus(text, isError) {
        if (!statusNode) {
            return;
        }
        statusNode.textContent = text || '';
        statusNode.style.color = isError ? '#b42318' : '#64748b';
    }

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function parseJsonResponse(response) {
        return response.text().then(function (rawText) {
            var text = String(rawText || '').trim();
            if (!text) {
                throw new Error('Chat API returned an empty response.');
            }
            try {
                return JSON.parse(text);
            } catch (error) {
                var preview = text.slice(0, 120).replace(/\s+/g, ' ');
                throw new Error('Chat API did not return JSON. Response starts with: ' + preview);
            }
        });
    }

    function getFilteredUsers() {
        var filter = (searchInput && searchInput.value ? searchInput.value : '').toLowerCase();
        return users.filter(function (user) {
            if (!filter) {
                return true;
            }
            return user.label.toLowerCase().indexOf(filter) !== -1 || user.email.toLowerCase().indexOf(filter) !== -1;
        });
    }

    function truncateText(text, maxLength) {
        text = String(text || '').trim();
        if (text.length <= maxLength) {
            return text;
        }
        return text.slice(0, Math.max(0, maxLength - 1)).trim() + '...';
    }

    function unreadBadgeHtml(count) {
        count = parseInt(count || 0, 10);
        if (!count) {
            return '';
        }
        return '<span class="floating-chat-unread-badge">' + escapeHtml(count > 99 ? '99+' : String(count)) + '</span>';
    }

    function getInitials(label, name) {
        var source = String(name || label || '').replace(/\([^)]*\)/g, '').trim();
        if (!source) {
            return 'U';
        }
        var words = source.split(/\s+/).filter(Boolean);
        if (words.length === 1) {
            return words[0].slice(0, 2).toUpperCase();
        }
        return (words[0].charAt(0) + words[1].charAt(0)).toUpperCase();
    }

    function updateTriggerBadge(totalUnread) {
        if (!triggerBadge) {
            return;
        }
        totalUnread = parseInt(totalUnread || 0, 10);
        if (totalUnread > 0) {
            triggerBadge.hidden = false;
            triggerBadge.textContent = totalUnread > 99 ? '99+' : String(totalUnread);
        } else {
            triggerBadge.hidden = true;
            triggerBadge.textContent = '0';
        }
    }

    function formatPreviewTime(value) {
        if (!value) {
            return '';
        }
        var date = new Date(String(value).replace(' ', 'T'));
        if (isNaN(date.getTime())) {
            return value;
        }
        var secondsAgo = Math.floor((Date.now() - date.getTime()) / 1000);
        if (secondsAgo < 60) {
            return 'just now';
        }
        if (secondsAgo < 3600) {
            return Math.floor(secondsAgo / 60) + ' min ago';
        }
        if (secondsAgo < 86400) {
            return Math.floor(secondsAgo / 3600) + ' hr ago';
        }
        if (secondsAgo < 604800) {
            return Math.floor(secondsAgo / 86400) + ' day' + (Math.floor(secondsAgo / 86400) === 1 ? '' : 's') + ' ago';
        }
        return date.toLocaleString([], {
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function formatMessageTime(value) {
        if (!value) {
            return '';
        }
        var date = new Date(String(value).replace(' ', 'T'));
        if (isNaN(date.getTime())) {
            return String(value);
        }
        return date.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function renderUnreadThreads() {
        if (!unreadPanel || !unreadList) {
            return;
        }
        var filteredUsers = getFilteredUsers();
        if (!filteredUsers || filteredUsers.length === 0) {
            unreadPanel.hidden = false;
            unreadList.innerHTML = '<div class="floating-chat-placeholder">No conversations yet.</div>';
            return;
        }

        unreadPanel.hidden = false;
        unreadList.innerHTML = filteredUsers.map(function (user) {
            var previewText = user.last_message ? ((user.last_message_is_mine ? 'You: ' : '') + user.last_message) : user.email;
            var previewTime = user.last_message_at ? formatPreviewTime(user.last_message_at) : '';
            return '<button type="button" class="floating-chat-unread-item' + (selectedUserId === user.id ? ' is-active' : '') + '" data-user-id="' + escapeHtml(user.id) + '">' +
                '<span class="floating-chat-unread-main">' +
                    '<span class="floating-chat-unread-avatar">' + escapeHtml(getInitials(user.label, user.name)) + '</span>' +
                    '<span class="floating-chat-unread-content">' +
                        '<span class="floating-chat-unread-row">' +
                            '<span class="floating-chat-unread-name">' + escapeHtml(user.label) + (parseInt(user.unread_count || 0, 10) > 0 ? unreadBadgeHtml(user.unread_count) : '') + '</span>' +
                            '<span class="floating-chat-unread-time">' + escapeHtml(previewTime) + '</span>' +
                        '</span>' +
                        '<span class="floating-chat-unread-preview">' + escapeHtml(truncateText(previewText, 70)) + '</span>' +
                    '</span>' +
                '</span>' +
                '</button>';
        }).join('');

        Array.prototype.forEach.call(unreadList.querySelectorAll('[data-user-id]'), function (button) {
            button.addEventListener('click', function () {
                selectChatUser(button.getAttribute('data-user-id') || '');
            });
        });
    }

    function selectChatUser(userId) {
        selectedUserId = userId || '';
        sseLastId = 0;  // reset so SSE starts from beginning of this thread
        closeSse();
        if (userSelect) {
            userSelect.value = selectedUserId;
        }
        if (searchResults) {
            searchResults.classList.remove('has-results');
            searchResults.innerHTML = '';
        }
        loadThread(selectedUserId);
        renderUnreadThreads();
    }

    function renderSearchResults(filteredUsers, filter) {
        if (!searchResults) {
            return;
        }
        searchResults.innerHTML = '';
        if (!filter) {
            searchResults.classList.remove('has-results');
            return;
        }

        if (filteredUsers.length === 0) {
            searchResults.classList.add('has-results');
            searchResults.innerHTML = '<div class="floating-chat-search-item" style="cursor:default;"><span class="floating-chat-search-meta">No users found.</span></div>';
            return;
        }

        searchResults.classList.add('has-results');
        searchResults.innerHTML = filteredUsers.slice(0, 12).map(function (user) {
            return '<button type="button" class="floating-chat-search-item" data-user-id="' + escapeHtml(user.id) + '">' +
                '<span class="floating-chat-search-name">' + escapeHtml(user.label) + unreadBadgeHtml(user.unread_count) + '</span>' +
                '<span class="floating-chat-search-meta">' + escapeHtml(user.email) + '</span>' +
                '</button>';
        }).join('');

        Array.prototype.forEach.call(searchResults.querySelectorAll('[data-user-id]'), function (button) {
            button.addEventListener('click', function () {
                selectChatUser(button.getAttribute('data-user-id') || '');
            });
        });
    }

    function renderUsers() {
        if (!userSelect) {
            return;
        }
        var filter = (searchInput && searchInput.value ? searchInput.value : '').toLowerCase();
        var filteredUsers = getFilteredUsers();
        userSelect.innerHTML = '<option value="">Select user</option>';
        filteredUsers.forEach(function (user) {
            var option = document.createElement('option');
            option.value = user.id;
            option.textContent = (user.unread_count ? '[' + user.unread_count + '] ' : '') + user.label + ' - ' + user.email;
            if (selectedUserId === user.id) {
                option.selected = true;
            }
            userSelect.appendChild(option);
        });

        renderSearchResults(filteredUsers, filter);
        renderUnreadThreads();

        if (filter && filteredUsers.length === 1 && selectedUserId !== filteredUsers[0].id) {
            selectChatUser(filteredUsers[0].id);
        }
    }

    function renderThread(messages) {
        if (!thread) {
            return;
        }
        if (!messages || messages.length === 0) {
            thread.innerHTML = '<div class="floating-chat-placeholder">No messages yet. Start the conversation.</div>';
            return;
        }
        thread.innerHTML = messages.map(function (message) {
            var statusTicks = '';
            if (message.is_mine) {
                if (message.is_read) {
                    statusTicks = '<span class="floating-chat-status-ticks is-read"><i class="fa fa-check"></i><i class="fa fa-check"></i></span>';
                } else {
                    statusTicks = '<span class="floating-chat-status-ticks is-sent"><i class="fa fa-check"></i></span>';
                }
            }
            var msgId = message.id ? ' data-msg-id="' + message.id + '"' : '';
            return '<div class="floating-chat-bubble ' + (message.is_mine ? 'is-mine' : 'is-other') + '"' + msgId + '>' +
                escapeHtml(message.message_text) +
                '<span class="floating-chat-message-meta"><span class="floating-chat-time">' + escapeHtml(formatMessageTime(message.created_at)) + '</span>' + statusTicks + '</span>' +
                '</div>';
        }).join('');
        thread.scrollTop = thread.scrollHeight;
    }

    function loadUsers() {
        var shouldSetLoading = users.length === 0;
        if (shouldSetLoading) {
            setStatus('Loading users...', false);
        }
        fetch('chat-api.php?action=users', { credentials: 'same-origin' })
            .then(parseJsonResponse)
            .then(function (data) {
                if (!data.ok) {
                    throw new Error(data.error || 'Could not load users');
                }
                users = Array.isArray(data.users) ? data.users : [];
                updateTriggerBadge(data.total_unread || 0);
                renderUsers();
                if (shouldSetLoading) {
                    setStatus('', false);
                }
            })
            .catch(function (error) {
                setStatus(error.message || 'Could not load users', true);
            });
    }

    /* ── SSE helpers ─────────────────────────────────────────────────── */
    function openSse(userId) {
        closeSse();
        if (!userId || typeof EventSource === 'undefined') {
            return;
        }
        var url = 'chat-sse.php?with=' + encodeURIComponent(userId)
                + '&last_id=' + sseLastId
                + '&csrf_token=' + encodeURIComponent(chatCsrfToken);
        sseSource = new EventSource(url, { withCredentials: true });

        sseSource.addEventListener('msg', function (e) {
            try {
                var msg = JSON.parse(e.data);
                if (msg.id > sseLastId) {
                    sseLastId = msg.id;
                    // Update SSE URL's last_id by reconnecting only happens via
                    // native EventSource reconnect; we patch the lastEventId header
                    // via the id field trick below instead.
                }
                appendOrUpdateBubble(msg);
            } catch (_) {}
        });

        sseSource.addEventListener('control', function (e) {
            try {
                var ctrl = JSON.parse(e.data);
                if (ctrl.reconnect) {
                    // Server asked us to reconnect with updated last_id
                    openSse(userId);
                }
            } catch (_) {}
        });

        sseSource.onerror = function () {
            // On error EventSource retries automatically after 3 s.
            // Silence console noise; the browser will reconnect.
        };
    }

    function closeSse() {
        if (sseSource) {
            sseSource.close();
            sseSource = null;
        }
        sseLastId = 0;
    }

    /* Append a single message bubble received via SSE, or skip if already rendered */
    function appendOrUpdateBubble(msg) {
        var thread = document.getElementById('floatingChatThread');
        if (!thread) { return; }
        // If a bubble with this id already exists just update tick status
        var existing = thread.querySelector('[data-msg-id="' + msg.id + '"]');
        if (existing) {
            if (msg.is_mine) {
                var ticks = existing.querySelector('.floating-chat-status-ticks');
                if (ticks && msg.is_read) {
                    ticks.className = 'floating-chat-status-ticks is-read';
                    ticks.innerHTML = '<i class="fa fa-check"></i><i class="fa fa-check"></i>';
                }
            }
            return;
        }
        // Remove placeholder if present
        var placeholder = thread.querySelector('.floating-chat-placeholder');
        if (placeholder) { placeholder.parentNode.removeChild(placeholder); }

        var statusTicks = '';
        if (msg.is_mine) {
            statusTicks = msg.is_read
                ? '<span class="floating-chat-status-ticks is-read"><i class="fa fa-check"></i><i class="fa fa-check"></i></span>'
                : '<span class="floating-chat-status-ticks is-sent"><i class="fa fa-check"></i></span>';
        }
        var div = document.createElement('div');
        div.className = 'floating-chat-bubble ' + (msg.is_mine ? 'is-mine' : 'is-other');
        div.setAttribute('data-msg-id', msg.id);
        div.innerHTML = escapeHtml(msg.message_text)
            + '<span class="floating-chat-message-meta">'
            + '<span class="floating-chat-time">' + escapeHtml(formatMessageTime(msg.created_at)) + '</span>'
            + statusTicks
            + '</span>';
        thread.appendChild(div);
        thread.scrollTop = thread.scrollHeight;
        // Refresh unread badge
        loadUsers();
    }

    function loadThread(userId) {
        if (!userId) {
            renderThread([]);
            userMeta.textContent = 'Choose a user to start chatting.';
            return;
        }
        var selected = users.find(function (user) { return user.id === userId; });
        if (selected) {
            userMeta.textContent = selected.label + ' - ' + selected.email;
        }
        setStatus('Loading messages...', false);
        fetch('chat-api.php?action=thread&with=' + encodeURIComponent(userId) + '&csrf_token=' + encodeURIComponent(chatCsrfToken), { credentials: 'same-origin' })
            .then(parseJsonResponse)
            .then(function (data) {
                if (!data.ok) {
                    throw new Error(data.error || 'Could not load messages');
                }
                var messages = data.messages || [];
                renderThread(messages);
                // Record highest id so SSE starts from here
                if (messages.length > 0) {
                    sseLastId = Math.max.apply(null, messages.map(function (m) { return m.id || 0; }));
                }
                setStatus('', false);
                loadUsers();
                // Open SSE stream for real-time delivery
                openSse(userId);
            })
            .catch(function (error) {
                setStatus(error.message || 'Could not load messages', true);
            });
    }

    function openPanel() {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        if (users.length === 0) {
            loadUsers();
        }
        if (!unreadRefreshTimer) {
            // Keep unread badge/list fresh; SSE handles thread messages in real-time
            unreadRefreshTimer = window.setInterval(function () {
                loadUsers();
            }, 5000);
        }
    }

    function closePanel() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        closeSse();
        if (unreadRefreshTimer) {
            window.clearInterval(unreadRefreshTimer);
            unreadRefreshTimer = null;
        }
    }

    trigger.addEventListener('click', function () {
        if (panel.classList.contains('is-open')) {
            closePanel();
        } else {
            openPanel();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closePanel);
    }

    if (searchInput) {
        searchInput.addEventListener('input', renderUsers);
    }

    if (userSelect) {
        userSelect.addEventListener('change', function () {
            selectedUserId = userSelect.value;
            loadThread(selectedUserId);
            renderUnreadThreads();
        });
    }

    function submitFloatingChat() {
            if (!selectedUserId) {
                setStatus('Choose a user first.', true);
                return false;
            }
            var messageText = messageInput ? messageInput.value.trim() : '';
            if (!messageText) {
                setStatus('Enter a message.', true);
                return false;
            }
            setStatus('Sending...', false);
            var payload = new FormData();
            payload.append('action', 'send');
            payload.append('csrf_token', chatCsrfToken);
            payload.append('recipient_id', selectedUserId);
            payload.append('message_text', messageText);

            fetch('chat-api.php', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin'
            })
                .then(parseJsonResponse)
                .then(function (data) {
                    if (!data.ok) {
                        throw new Error(data.error || 'Could not send message');
                    }
                    if (messageInput) {
                        messageInput.value = '';
                    }
                    if (messageInput) {
                        messageInput.value = '';
                    }
                    setStatus('', false);
                    // SSE will push the bubble back; just refresh unread counts
                    loadUsers();
                })
                .catch(function (error) {
                    setStatus(error.message || 'Could not send message', true);
                });

            return true;
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            submitFloatingChat();
        });
    }

    if (messageInput) {
        messageInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                submitFloatingChat();
            }
        });
    }

    renderThread([]);
    loadUsers();
})();
</script>
