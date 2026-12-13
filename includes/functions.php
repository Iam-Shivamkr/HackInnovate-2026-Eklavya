<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(419);
            exit('Invalid or expired form token. Please go back and retry.');
        }
    }
}
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function require_role(string $role): array
{
    global $pdo;
    $user = current_user();
    if (!$user || $user['role'] !== $role) redirect('/HackInnovate-Eklavya/login.php');
    if ($role === 'super_admin') {
        $q = $pdo->prepare("SELECT status FROM super_admins WHERE id=?");
        $q->execute([$user['id']]);
        if ($q->fetchColumn() !== 'active') {
            $_SESSION = [];
            session_destroy();
            redirect('/HackInnovate-Eklavya/login.php');
        }
    } elseif (in_array($role, ['admin', 'staff'], true)) {
        $table = $role === 'admin' ? 'admins' : 'staff';
        $q = $pdo->prepare("SELECT a.status,c.status company_status,c.deleted_at FROM {$table} a JOIN companies c ON c.id=a.company_id WHERE a.id=? AND a.company_id=?");
        $q->execute([$user['id'], $user['company_id']]);
        $state = $q->fetch();
        if (!$state || $state['status'] !== 'active' || $state['company_status'] !== 'active' || $state['deleted_at'] !== null) {
            $_SESSION = [];
            session_destroy();
            redirect('/HackInnovate-Eklavya/login.php');
        }
    }
    return $user;
}
function log_event(PDO $pdo, int $companyId, int $tokenId, string $actorType, ?int $actorId, string $event, ?string $old, ?string $new, ?string $notes = null): void
{
    $q = $pdo->prepare("INSERT INTO queue_events (company_id,token_id,actor_type,actor_id,event_type,old_status,new_status,notes) VALUES (?,?,?,?,?,?,?,?)");
    $q->execute([$companyId, $tokenId, $actorType, $actorId, $event, $old, $new, $notes]);
}
function page_header(string $title, bool $public = false): void
{
    $user = $public ? null : current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#172b3d"><title>' . e($title) . ' | QueueFlow</title><link rel="icon" href="/HackInnovate-Eklavya/assets/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/HackInnovate-Eklavya/assets/favicon.svg"><link rel="stylesheet" href="/HackInnovate-Eklavya/assets/css/style.css"><link rel="stylesheet" href="/HackInnovate-Eklavya/assets/css/animations.css"><link rel="stylesheet" href="/HackInnovate-Eklavya/assets/css/three-effects.css"><script type="module" src="/HackInnovate-Eklavya/assets/js/animation-manager.js"></script></head><body>';
    if ($user) {
        $role = $user['role'];
        $nav = [];
        if ($role === 'super_admin') $nav = [
            ['Platform overview', '/HackInnovate-Eklavya/superadmin/dashboard.php', 'grid-2x2'],
            ['Contact messages', '/HackInnovate-Eklavya/superadmin/messages.php', 'mail'],
            ['Companies', '/HackInnovate-Eklavya/superadmin/companies/index.php', 'building-2'],
            ['Archived companies', '/HackInnovate-Eklavya/superadmin/companies/archived.php', 'archive'],
            ['Create company', '/HackInnovate-Eklavya/superadmin/companies/create.php', 'plus-circle'],
            ['My profile', '/HackInnovate-Eklavya/superadmin/profile.php', 'user-round']
        ];
        elseif ($role === 'admin') $nav = [
            ['Dashboard', '/HackInnovate-Eklavya/admin/dashboard.php', 'grid-2x2'],
            ['Departments', '/HackInnovate-Eklavya/admin/departments/index.php', 'layers'],
            ['Counters', '/HackInnovate-Eklavya/admin/counters/index.php', 'layout-grid'],
            ['Staff accounts', '/HackInnovate-Eklavya/admin/staff/index.php', 'users'],
            ['Queue operations', '/HackInnovate-Eklavya/admin/queue.php', 'list-ordered'],
            ['Reports', '/HackInnovate-Eklavya/admin/reports.php', 'chart-no-axes-column'],
            ['Company settings', '/HackInnovate-Eklavya/admin/settings.php', 'settings'],
            ['My profile', '/HackInnovate-Eklavya/admin/profile.php', 'user-round']
        ];
        else $nav = [
            ['My workspace', '/HackInnovate-Eklavya/staff/dashboard.php', 'monitor'],
            ['My profile', '/HackInnovate-Eklavya/staff/profile.php', 'user-round']
        ];
        echo '<div class="app-shell" data-three-background><aside class="sidebar" id="appSidebar" aria-label="Workspace navigation"><div class="sidebar-head"><a class="brand" href="/HackInnovate-Eklavya/"><span class="brand-mark">Q</span><span>QueueFlow<small class="brand-sub">QUEUE MANAGEMENT</small></span></a><button class="sidebar-close" type="button" onclick="closeSidebar()" aria-label="Close navigation">×</button></div><div class="sidebar-label">WORKSPACE</div><nav class="side-nav">';
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
        foreach ($nav as $item) {
            $active = ($currentPath === $item[1]) ? ' active' : '';
            echo '<a class="side-link' . $active . '" href="' . e($item[1]) . '"><span class="nav-icon">' . e(strtoupper(substr($item[0], 0, 1))) . '</span>' . e($item[0]) . '</a>';
        }
        echo '</nav><div class="sidebar-bottom"><div class="user-mini"><span class="avatar">' . e(strtoupper(substr($user['name'], 0, 1))) . '</span><span><strong>' . e($user['name']) . '</strong><small>' . e(str_replace('_', ' ', ucfirst($role))) . '</small></span></div><button class="logout-link" type="button" onclick="confirmLogout()">↪ Sign out</button></div></aside><div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()" aria-hidden="true"></div><section class="app-main"><header class="app-topbar"><button class="menu-toggle" type="button" onclick="toggleSidebar()" aria-label="Open navigation" aria-controls="appSidebar" aria-expanded="false">☰</button><div><strong>' . e($title) . '</strong><small>' . e($user['company_name'] ?? 'QueueFlow Platform') . '</small></div><div class="topbar-actions"><span class="online-indicator">● Online</span><a class="avatar avatar-link" href="' . ($role === 'admin' ? '/HackInnovate-Eklavya/admin/profile.php' : ($role === 'staff' ? '/HackInnovate-Eklavya/staff/profile.php' : '/HackInnovate-Eklavya/superadmin/profile.php')) . '">' . e(strtoupper(substr($user['name'], 0, 1))) . '</a></div></header><main class="container app-container">';
    } else {
        echo '<header class="public-topbar"><a class="brand" href="/HackInnovate-Eklavya/"><span class="brand-mark">Q</span> QueueFlow</a><nav><a href="/HackInnovate-Eklavya/#why-us">Why QueueFlow</a><a href="/HackInnovate-Eklavya/#how-it-works">How it works</a><a href="/HackInnovate-Eklavya/#contact">Contact</a><a class="btn secondary" href="/HackInnovate-Eklavya/public/track.php">Track token</a><a class="btn primary" href="/HackInnovate-Eklavya/login.php">Staff login</a></nav></header><main class="container public-container">';
    }
}
function page_footer(bool $public = false): void
{
    if (current_user() && !$public) echo '</main><footer class="footer app-footer"><span>QueueFlow · Smart Digital Queue Management</span><span><a href="/HackInnovate-Eklavya/">Public website</a><button type="button" class="logout-link" onclick="confirmLogout()">Logout</button></span></footer></section></div>';
    else echo '</main><footer class="footer">QueueFlow · Smart Digital Queue Management</footer>';
    echo '<div class="logout-modal" id="logoutModal" role="dialog" aria-modal="true" aria-labelledby="logoutTitle" aria-hidden="true"><div class="logout-modal-card"><div class="eyebrow">QUEUEFLOW SESSION</div><h2 id="logoutTitle">Confirm Logout?</h2><p>Are you sure you want to log out of your account?</p><div class="logout-modal-actions"><button type="button" class="btn secondary" id="cancelLogout">Cancel</button><button type="button" class="btn danger" id="confirmLogout">Yes, Logout</button></div></div></div>';
    echo '<script>
    function toggleSidebar(){
      const open=document.body.classList.toggle("sidebar-open");
      const button=document.querySelector(".menu-toggle");
      if(button)button.setAttribute("aria-expanded",open?"true":"false");
    }
    function closeSidebar(){
      document.body.classList.remove("sidebar-open");
      const button=document.querySelector(".menu-toggle");
      if(button)button.setAttribute("aria-expanded","false");
    }
function confirmLogout(){
  const modal=document.getElementById("logoutModal");
  if(!modal)return;
  modal.classList.add("show");
  modal.setAttribute("aria-hidden","false");
  document.getElementById("cancelLogout").focus();
}
document.addEventListener("DOMContentLoaded",function(){
  const backdrop=document.getElementById("sidebarBackdrop");
  if(backdrop)backdrop.addEventListener("click",closeSidebar);
  document.querySelectorAll(".sidebar .side-link").forEach(function(link){
    link.addEventListener("click",closeSidebar);
  });
  const modal=document.getElementById("logoutModal");
  if(!modal)return;
  document.getElementById("cancelLogout").addEventListener("click",function(){
    modal.classList.remove("show");
    modal.setAttribute("aria-hidden","true");
  });
  document.getElementById("confirmLogout").addEventListener("click",function(){
    window.location.href="/HackInnovate-Eklavya/logout.php";
  });
  modal.addEventListener("click",function(event){if(event.target===modal){modal.classList.remove("show");modal.setAttribute("aria-hidden","true");}});
  document.addEventListener("keydown",function(event){
    if(event.key==="Escape"){
      if(modal.classList.contains("show")){modal.classList.remove("show");modal.setAttribute("aria-hidden","true");}
      closeSidebar();
    }
  });
});
</script></body></html>';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
}
function company_row(PDO $pdo, int $companyId): ?array
{
    $q = $pdo->prepare("SELECT * FROM companies WHERE id=? LIMIT 1");
    $q->execute([$companyId]);
    return $q->fetch() ?: null;
}
function update_token_status(PDO $pdo, array $token, string $newStatus, string $actorType, ?int $actorId, string $note = ''): void
{
    $allowed = ['called' => 'called_at', 'serving' => 'serving_at', 'completed' => 'completed_at', 'skipped' => 'skipped_at', 'cancelled' => 'cancelled_at', 'no_show' => 'no_show_at'];
    if (!in_array($newStatus, ['called', 'serving', 'completed', 'skipped', 'cancelled', 'no_show'], true)) {
        throw new InvalidArgumentException('Invalid token status.');
    }
    $column = $allowed[$newStatus] ?? null;
    $sql = "UPDATE tokens SET status=?" . ($column ? ", {$column}=NOW()" : '') . " WHERE id=? AND company_id=?";
    $q = $pdo->prepare($sql);
    $q->execute([$newStatus, $token['id'], $token['company_id']]);
    log_event($pdo, (int)$token['company_id'], (int)$token['id'], $actorType, $actorId, $newStatus, $token['status'], $newStatus, $note);
}

function notify_superadmin_company_registered(PDO $pdo, array $company): void
{
    $recipient = '+918239727105';
    $message = "QueueFlow: New company registered\nCompany: " . $company['company_name'] . "\nCode: " . $company['company_code'] . "\nAdmin: " . $company['admin_email'];
    $token = getenv('QUEUEFLOW_WA_ACCESS_TOKEN') ?: '';
    $phoneId = getenv('QUEUEFLOW_WA_PHONE_NUMBER_ID') ?: '';
    $status = 'skipped';
    $response = 'WhatsApp credentials not configured; notification queued for setup.';
    if ($token !== '' && $phoneId !== '' && function_exists('curl_init')) {
        $templateName = getenv('QUEUEFLOW_WA_TEMPLATE_NAME') ?: 'queueflow_company_registered';
        $language = getenv('QUEUEFLOW_WA_TEMPLATE_LANGUAGE') ?: 'en_US';
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => preg_replace('/\D/', '', $recipient),
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $language],
                'components' => [['type' => 'body', 'parameters' => [
                    ['type' => 'text', 'text' => $company['company_name']],
                    ['type' => 'text', 'text' => $company['company_code']],
                    ['type' => 'text', 'text' => $company['admin_email']]
                ]]]
            ]
        ];
        $ch = curl_init('https://graph.facebook.com/v22.0/' . rawurlencode($phoneId) . '/messages');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Content-Type: application/json'], CURLOPT_POSTFIELDS => json_encode($payload), CURLOPT_TIMEOUT => 12]);
        $body = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        $response = $body !== false ? $body : $err;
        $status = ($http >= 200 && $http < 300) ? 'sent' : 'failed';
    }
    $q = $pdo->prepare("INSERT INTO notification_logs(channel,recipient,event_type,payload,delivery_status,provider_response) VALUES('whatsapp',?,'company_registered',?,?,?)");
    $q->execute([$recipient, $message, $status, $response]);
}
