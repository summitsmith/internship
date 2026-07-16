<?php
$studentId = isset($_GET['id']) ? $_GET['id'] : '';
$_SESSION['id'] = $studentId;

include('dbconfig.php');

$safeStudentId = mysqli_real_escape_string($conn, $studentId);
$sql = "SELECT id, dateofentry, weeknumber, weekcomment, studentid, supervisorid FROM logbookcoments WHERE studentid = '$safeStudentId' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$weekOrder = array();
for ($weekNum = 1; $weekNum <= 12; $weekNum++) {
    $weekOrder[] = 'Week ' . $weekNum;
}

$groupedByWeek = array();
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $weekLabel = trim((string)$row['weeknumber']);
        if ($weekLabel === '') {
            $weekLabel = 'Unspecified Week';
        }

        if (!isset($groupedByWeek[$weekLabel])) {
            $groupedByWeek[$weekLabel] = array();
        }
        $groupedByWeek[$weekLabel][] = $row;
    }
}

$weekKeys = array_keys($groupedByWeek);
usort($weekKeys, function ($a, $b) use ($weekOrder) {
    $idxA = array_search($a, $weekOrder, true);
    $idxB = array_search($b, $weekOrder, true);

    $idxA = ($idxA === false) ? 999 : $idxA;
    $idxB = ($idxB === false) ? 999 : $idxB;

    if ($idxA === $idxB) {
        return strcmp($a, $b);
    }
    return $idxA - $idxB;
});

$defaultWeek = !empty($weekKeys) ? $weekKeys[0] : '';
?>

<div class="legacy-fragment legacy-comments-stream">
    <?php if (!empty($weekKeys)): ?>
        <div class="legacy-week-tabs" id="legacy-week-tabs">
            <?php foreach ($weekKeys as $weekKey): ?>
                <?php $activeClass = ($weekKey === $defaultWeek) ? 'is-active' : ''; ?>
                <button type="button" class="legacy-week-tab <?php echo $activeClass; ?>" data-week-target="<?php echo htmlspecialchars($weekKey); ?>">
                    <?php echo htmlspecialchars($weekKey); ?>
                    <span class="legacy-week-tab-count"><?php echo count($groupedByWeek[$weekKey]); ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="legacy-week-panels" id="legacy-week-panels">
            <?php foreach ($weekKeys as $weekKey): ?>
                <?php $activePanelClass = ($weekKey === $defaultWeek) ? 'is-active' : ''; ?>
                <section class="legacy-week-panel <?php echo $activePanelClass; ?>" data-week-panel="<?php echo htmlspecialchars($weekKey); ?>">
                    <?php foreach ($groupedByWeek[$weekKey] as $row): ?>
                        <article class="legacy-comment-card">
                            <div class="legacy-comment-card-header">
                                <h3 class="legacy-comment-card-title"><?php echo htmlspecialchars($weekKey); ?></h3>
                                <span class="legacy-comment-card-meta">Comment made on: <?php echo htmlspecialchars($row['dateofentry']); ?></span>
                            </div>
                            <div class="legacy-comment-content"><?php echo $row['weekcomment']; ?></div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="legacy-empty-state">No comments have been posted for this student yet.</div>
    <?php endif; ?>
</div>

<script type="text/javascript">
    (function () {
        var tabsRoot = document.getElementById('legacy-week-tabs');
        var panelsRoot = document.getElementById('legacy-week-panels');
        if (!tabsRoot || !panelsRoot) {
            return;
        }

        var tabButtons = tabsRoot.querySelectorAll('.legacy-week-tab');
        var panels = panelsRoot.querySelectorAll('.legacy-week-panel');

        function activateWeek(weekKey) {
            tabButtons.forEach(function (btn) {
                var isActive = btn.getAttribute('data-week-target') === weekKey;
                btn.classList.toggle('is-active', isActive);
            });

            panels.forEach(function (panel) {
                var isActive = panel.getAttribute('data-week-panel') === weekKey;
                panel.classList.toggle('is-active', isActive);
            });
        }

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateWeek(btn.getAttribute('data-week-target'));
            });
        });
    })();
</script>