<?php
include('dbconfig.php');

$studentId = isset($_GET['regno']) ? $_GET['regno'] : '';
$safeStudentId = mysqli_real_escape_string($conn, $studentId);
?>

<div class="legacy-fragment legacy-logbook-fragment">
	<div class="tabs legacy-week-tabs">
		<ul class="nav nav-tabs nav-justified">
			<?php for ($week = 1; $week <= 12; $week++): ?>
				<li class="<?php echo $week === 1 ? 'active' : ''; ?>"><a href="#week<?php echo $week; ?>" data-toggle="tab">Week <?php echo $week; ?></a></li>
			<?php endfor; ?>
		</ul>

		<div class="panel-body tab-content">
			<?php for ($week = 1; $week <= 12; $week++): ?>
				<?php
				$activitySql = "SELECT dateofactivity, dateofentry, activities, attachment_path, attachment_name FROM logbook WHERE student_id = '$safeStudentId' AND weeknumber = 'Week $week' ORDER BY dateofactivity";
				$activityResult = mysqli_query($conn, $activitySql);

				$commentSql = "SELECT weekcomment FROM logbookcoments WHERE studentid = '$safeStudentId' AND weeknumber = 'Week $week' LIMIT 1";
				$commentResult = mysqli_query($conn, $commentSql);
				$commentRow = $commentResult ? mysqli_fetch_assoc($commentResult) : null;
				?>
				<div class="tab-pane <?php echo $week === 1 ? 'active' : ''; ?>" id="week<?php echo $week; ?>">
					<div class="legacy-entry-list">
						<?php if ($activityResult && mysqli_num_rows($activityResult) > 0): ?>
							<?php while ($activity = mysqli_fetch_assoc($activityResult)): ?>
								<?php
								$attachmentPath = isset($activity['attachment_path']) ? trim((string)$activity['attachment_path']) : '';
								$attachmentName = isset($activity['attachment_name']) ? trim((string)$activity['attachment_name']) : '';
								if ($attachmentName === '' && $attachmentPath !== '') {
									$attachmentName = basename($attachmentPath);
								}
								$attachmentExt = strtolower(pathinfo($attachmentName, PATHINFO_EXTENSION));
								$isImageAttachment = in_array($attachmentExt, array('jpg', 'jpeg', 'png', 'bmp', 'gif', 'webp'), true);
								$attachmentTypeLabel = strtoupper($attachmentExt);
								if ($isImageAttachment) {
									$attachmentTypeLabel = 'IMAGE';
								} else if ($attachmentExt === 'pdf') {
									$attachmentTypeLabel = 'PDF';
								} else if ($attachmentExt === 'doc' || $attachmentExt === 'docx') {
									$attachmentTypeLabel = 'DOC';
								} else if ($attachmentExt === 'xls' || $attachmentExt === 'xlsx') {
									$attachmentTypeLabel = 'XLS';
								}
								?>
								<article class="legacy-entry-item">
									<div class="legacy-entry-header">
										<h3 class="legacy-entry-title">Field Activity for: <?php echo htmlspecialchars($activity['dateofactivity']); ?></h3>
										<span class="legacy-entry-meta">Entered on: <?php echo htmlspecialchars($activity['dateofentry']); ?></span>
									</div>
									<div class="legacy-entry-body"><?php echo $activity['activities']; ?></div>
									<?php if ($attachmentPath !== '' && $isImageAttachment): ?>
										<div style="margin-top:10px;">
											<a href="<?php echo htmlspecialchars(str_replace('\\', '/', $attachmentPath), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" title="Open image attachment">
												<img src="<?php echo htmlspecialchars(str_replace('\\', '/', $attachmentPath), ENT_QUOTES, 'UTF-8'); ?>" alt="Attachment" style="max-width:240px;max-height:170px;border-radius:8px;border:1px solid #d8e2ef;display:block;"/>
											</a>
										</div>
									<?php endif; ?>
									<?php if ($attachmentPath !== ''): ?>
										<div class="legacy-entry-meta" style="margin-top:8px;">
											<a href="<?php echo htmlspecialchars(str_replace('\\', '/', $attachmentPath), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-xs btn-info">
												<span class="fa fa-paperclip"></span> View Attachment: <?php echo htmlspecialchars($attachmentName, ENT_QUOTES, 'UTF-8'); ?>
												<span class="label label-default" style="margin-left:6px;"><?php echo htmlspecialchars($attachmentTypeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
											</a>
										</div>
									<?php endif; ?>
								</article>
							<?php endwhile; ?>
						<?php else: ?>
							<div class="legacy-empty-state">No activities recorded for Week <?php echo $week; ?> yet.</div>
						<?php endif; ?>

						<div class="legacy-comment-box">
							<h3 class="legacy-section-title">Field Supervisor Comment</h3>
							<div class="legacy-comment-content">
								<?php echo ($commentRow && !empty($commentRow['weekcomment'])) ? $commentRow['weekcomment'] : 'No comment available for Week ' . $week . '.'; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</div>
