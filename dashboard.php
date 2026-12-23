<?php
declare(strict_types=1);
require_once __DIR__.'/app/bootstrap.php';
require_once BASE_PATH.'/app/core/Database.php';
require_once BASE_PATH.'/app/helpers/security.php';
$user=current_user();
if(!$user) redirect('auth/login.php');
$pdo=Database::connection($config['database']);
$me=(int)$user['id'];

$statsQuery=$pdo->prepare("SELECT
 (SELECT COUNT(*) FROM notifications WHERE recipient_id=:notices AND is_read=0) unread,
 (SELECT COUNT(*) FROM follow_requests WHERE target_id=:requests) requests,
 (SELECT COUNT(*) FROM saved_posts WHERE user_id=:saved) saved,
 (SELECT COUNT(*) FROM posts WHERE user_id=:posts AND created_at >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')) month_posts");
$statsQuery->execute(['notices'=>$me,'requests'=>$me,'saved'=>$me,'posts'=>$me]);
$stats=$statsQuery->fetch() ?: ['unread'=>0,'requests'=>0,'saved'=>0,'month_posts'=>0];

$recentQuery=$pdo->prepare("SELECT n.type,n.created_at,u.username,u.display_name FROM notifications n LEFT JOIN users u ON u.id=n.actor_id WHERE n.recipient_id=:me ORDER BY n.created_at DESC LIMIT 8");
$recentQuery->execute(['me'=>$me]);
$activity=$recentQuery->fetchAll();

$suggestQuery=$pdo->prepare("SELECT u.id,u.username,u.display_name,u.avatar_path,
 (SELECT COUNT(*) FROM follows f WHERE f.followed_id=u.id) AS follower_count
 FROM users u
 WHERE u.id<>:me
 AND NOT EXISTS(SELECT 1 FROM follows f WHERE f.follower_id=:me2 AND f.followed_id=u.id)
 AND NOT EXISTS(SELECT 1 FROM follow_requests r WHERE r.requester_id=:me3 AND r.target_id=u.id)
 ORDER BY u.created_at DESC LIMIT 5");
$suggestQuery->execute(['me'=>$me,'me2'=>$me,'me3'=>$me]);
$suggestions=$suggestQuery->fetchAll();

$savedQuery=$pdo->prepare("SELECT p.id,p.caption,p.media_path,p.created_at,u.username,u.display_name FROM saved_posts s JOIN posts p ON p.id=s.post_id JOIN users u ON u.id=p.user_id WHERE s.user_id=:me ORDER BY s.created_at DESC LIMIT 3");
$savedQuery->execute(['me'=>$me]);
$savedMoments=$savedQuery->fetchAll();

function dashboard_activity_label(array $item): string {
 $actor=trim((string)($item['display_name']??'Someone'));
 return match((string)$item['type']){
  'follow'=>$actor.' started following you.',
  'like'=>$actor.' liked a moment you shared.',
  'comment'=>$actor.' commented on your moment.',
  'message'=>$actor.' sent you a message.',
  default=>'You have a new update.'
 };
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard · Instabam</title>
<link rel="stylesheet" href="assets/css/app.css"><link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<div class="page dash-page">
<header class="topbar"><a class="brand" href="dashboard.php"><span class="brand-mark">i.</span><span>Instabam</span></a><span class="dash-top-note">A home for moments worth keeping</span><form method="post" action="auth/logout.php"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><button class="nav-button" type="submit">Sign out</button></form></header>
<div class="dash-shell">
<aside class="dash-sidebar">
 <div class="dash-side-user"><span class="dash-side-initial"><?=e(strtoupper(substr((string)$user['display_name'],0,1)))?></span><div><strong><?=e($user['display_name'])?></strong><small>@<?=e($user['username'])?></small></div></div>
 <span class="dash-side-label">YOUR SPACE</span>
 <nav class="dash-side-nav" aria-label="Main navigation">
  <a class="dash-side-link active" href="dashboard.php"><span>⌂</span> Overview</a>
  <a class="dash-side-link" href="feed.php"><span>◫</span> The feed</a>
  <a class="dash-side-link" href="feed.php#share"><span>＋</span> Share a moment</a>
  <a class="dash-side-link" href="profile.php"><span>◎</span> My profile</a>
  <a class="dash-side-link" href="edit-profile.php"><span>✎</span> Edit profile</a>
  <a class="dash-side-link" href="messages.php"><span>✉</span> Messages</a>
 </nav>
 <span class="dash-side-label">YOUR COLLECTION</span>
 <nav class="dash-side-nav" aria-label="Personal collection">
  <a class="dash-side-link" href="profile.php"><span>▦</span> My moments</a>
  <a class="dash-side-link" href="feed.php"><span>♡</span> Saved & liked</a>
 </nav>
 <div class="dash-side-bottom"><span>INSTABAM</span><p>Keep the little things close.</p></div>
</aside>
<main class="dashboard">
 <section class="dash-welcome"><span class="eyebrow">YOUR SPACE, AT A GLANCE</span><h1>Good to see you,<br><em><?=e($user['display_name'])?>.</em></h1><p>Here’s what’s happening around your corner of Instabam today.</p><div class="dash-welcome-actions"><a class="nav-button" href="feed.php#share">＋ Share a moment</a><a class="dash-text-link" href="feed.php">Catch up on the feed ↗</a></div></section>
 <section class="dash-overview-grid">
  <a class="dash-overview-card" href="feed.php"><span class="dash-overview-icon">◷</span><span class="dash-overview-label">New activity</span><strong><?=number_format((int)$stats['unread'])?></strong><small>Unread updates</small></a>
  <a class="dash-overview-card" href="profile.php"><span class="dash-overview-icon">＋</span><span class="dash-overview-label">Follow requests</span><strong><?=number_format((int)$stats['requests'])?></strong><small>Waiting for your response</small></a>
  <a class="dash-overview-card" href="feed.php"><span class="dash-overview-icon">▣</span><span class="dash-overview-label">Saved moments</span><strong><?=number_format((int)$stats['saved'])?></strong><small>Worth coming back to</small></a>
  <a class="dash-overview-card" href="profile.php"><span class="dash-overview-icon">✧</span><span class="dash-overview-label">Shared this month</span><strong><?=number_format((int)$stats['month_posts'])?></strong><small>Moments you’ve posted</small></a>
 </section>
 <div class="dash-content-grid">
  <section class="dash-panel dash-activity-panel"><div class="dash-panel-head"><div><span class="eyebrow">STAY IN THE LOOP</span><h2>What’s new</h2></div><span class="dash-count"><?=number_format((int)$stats['unread'])?> unread</span></div>
  <?php if(!$activity):?><div class="dash-empty"><span>✧</span><p>Your activity will appear here as people connect with your moments.</p></div><?php else:?><div class="activity-list"><?php foreach($activity as $item):?><div class="activity-item"><span class="activity-mark"><?= $item['type']==='like'?'♡':($item['type']==='comment'?'✎':($item['type']==='follow'?'＋':'✉'))?></span><div><?=e(dashboard_activity_label($item))?><small><?=e(date('M j · g:i a',strtotime($item['created_at'])))?></small></div></div><?php endforeach;?></div><?php endif;?>
  </section>
  <section class="dash-panel dash-discover-panel"><div class="dash-panel-head"><div><span class="eyebrow">GROW YOUR CIRCLE</span><h2>People to discover</h2></div><a href="feed.php">Explore ↗</a></div>
  <?php if(!$suggestions):?><div class="dash-empty"><p>You’re all caught up. Check the feed for more moments.</p></div><?php else:?><div class="dash-suggestions"><?php foreach($suggestions as $person):?><a class="dash-suggestion" href="profile.php?u=<?=rawurlencode($person['username'])?>"><span class="dash-suggestion-avatar"><?php if($person['avatar_path']):?><img src="<?=e($person['avatar_path'])?>" alt=""><?php else:?><?=e(strtoupper(substr($person['display_name'],0,1)))?><?php endif;?></span><span class="dash-suggestion-info"><strong><?=e($person['display_name'])?></strong><small>@<?=e($person['username'])?> · <?=number_format((int)$person['follower_count'])?> followers</small></span><span class="dash-follow-mark">↗</span></a><?php endforeach;?></div><?php endif;?>
  </section>
 </div>
 <section class="dash-panel dash-saved-panel"><div class="dash-panel-head"><div><span class="eyebrow">KEEP CLOSE</span><h2>Recently saved</h2></div><a href="feed.php">Visit the feed ↗</a></div>
 <?php if(!$savedMoments):?><div class="dash-empty dash-saved-empty"><p>When you save a moment from the feed, it’ll be easy to find it here.</p><a href="feed.php">Find a moment to save →</a></div><?php else:?><div class="dash-saved-list"><?php foreach($savedMoments as $saved):?><a class="dash-saved-item" href="feed.php#post-<?= (int)$saved['id']?>"><img src="<?=e($saved['media_path'])?>" alt=""><span><strong><?=e($saved['display_name'])?></strong><small>@<?=e($saved['username'])?></small><p><?=e(substr((string)$saved['caption'],0,95))?></p></span></a><?php endforeach;?></div><?php endif;?>
 </section>
</main>
</div>
<footer class="footer">© <?=date('Y')?> Instabam · Made for moments worth keeping.</footer>
</div>
</body></html>
