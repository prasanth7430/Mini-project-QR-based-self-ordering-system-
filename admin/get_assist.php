<?php
ob_start();
session_start();
include("../config/db.php");
ob_clean();
header('Content-Type: text/html; charset=utf-8');

$typeConfig = [
    'Waiter'  => ['icon' => '🧑‍🍳', 'label' => 'Call Waiter'],
    'Water'   => ['icon' => '💧',   'label' => 'Request Water'],
    'Bill'    => ['icon' => '🧾',   'label' => 'Request Bill'],
    'Cutlery' => ['icon' => '🍴',   'label' => 'Request Cutlery'],
    'General' => ['icon' => '🔔',   'label' => 'Needs Assistance'],
];

$result = $conn->query(
    "SELECT * FROM assistance_requests WHERE status='Pending' ORDER BY request_time DESC"
);

if (!$result || $result->num_rows === 0) {
    exit;
}

while ($row = $result->fetch_assoc()) {
    $type = $row['request_type'] ?? 'General';
    $cfg  = isset($typeConfig[$type]) ? $typeConfig[$type] : $typeConfig['General'];
    echo '
    <div class="assist-item">
      <div style="display:flex;align-items:center;gap:10px">
        <span style="font-size:24px;background:rgba(255,255,255,0.15);width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center">' . $cfg['icon'] . '</span>
        <div>
          <strong style="font-size:14px">' . htmlspecialchars($cfg['label']) . '</strong>
          <small style="display:block;opacity:0.75;margin-top:2px">Table ' . intval($row['table_no']) . ' &nbsp;&middot;&nbsp; ' . htmlspecialchars($row['request_time'] ?? '') . '</small>
        </div>
      </div>
      <form method="POST" action="resolve_assist.php" style="display:inline">
        <input type="hidden" name="id" value="' . intval($row['id']) . '">
        <button type="submit" style="background:rgba(255,255,255,0.2);border:2px solid rgba(255,255,255,0.5);
          color:white;padding:8px 16px;border-radius:10px;cursor:pointer;font-weight:800;font-size:13px">
          ✅ Done
        </button>
      </form>
    </div>';
}
