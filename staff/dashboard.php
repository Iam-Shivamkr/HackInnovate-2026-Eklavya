<?php
require_once __DIR__.'/../includes/bootstrap.php';$u=require_role('staff');$cid=(int)$u['company_id'];$sid=(int)$u['id'];
$s=$pdo->prepare("SELECT s.*,c.counter_name,d.department_name FROM staff s LEFT JOIN counters c ON c.id=s.counter_id LEFT JOIN departments d ON d.id=s.department_id WHERE s.id=? AND s.company_id=?");$s->execute([$sid,$cid]);$staff=$s->fetch();
if(!$staff||!$staff['counter_id']){page_header('Counter Workspace');echo '<div class="card"><div class="alert error">No counter is assigned to your account. Contact your Company Admin.</div></div>';page_footer();exit;}
$msg='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=$_POST['action']??'';
 if($action==='next'){
  $pdo->beginTransaction();
  try{
   $busy=$pdo->prepare("SELECT id,token_number FROM tokens WHERE company_id=? AND counter_id=? AND status IN ('called','serving') LIMIT 1 FOR UPDATE");$busy->execute([$cid,$staff['counter_id']]);$current=$busy->fetch();
   if($current){$msg='Finish the current token '.$current['token_number'].' before calling another.';}
   else{$q=$pdo->prepare("SELECT * FROM tokens WHERE company_id=? AND counter_id=? AND status='pending' ORDER BY queue_priority,queue_sequence LIMIT 1 FOR UPDATE");$q->execute([$cid,$staff['counter_id']]);$t=$q->fetch();if($t){update_token_status($pdo,$t,'called','staff',$sid,'Called by counter staff');$msg='Token '.$t['token_number'].' has been called.';}else $msg='There are no pending tokens at this counter.';}
   $pdo->commit();
  }catch(Throwable $e){$pdo->rollBack();$error='Unable to call the next token. Please retry.';}
 }else{
  $id=(int)($_POST['token_id']??0);$q=$pdo->prepare("SELECT * FROM tokens WHERE id=? AND company_id=? AND counter_id=?");$q->execute([$id,$cid,$staff['counter_id']]);$t=$q->fetch();
  if($t){$map=['start'=>['called','serving'],'complete'=>['serving','completed'],'skip'=>[['pending','called'],'skipped'],'noshow'=>[['pending','called'],'no_show']];
   if(isset($map[$action])){$allowed=is_array($map[$action][0])?$map[$action][0]:[$map[$action][0]];$new=$map[$action][1];if(in_array($t['status'],$allowed,true)){update_token_status($pdo,$t,$new,'staff',$sid,'Updated by counter staff');$msg=$t['token_number'].' marked '.$new.'.';}}
  }
 }
}
$q=$pdo->prepare("SELECT * FROM tokens WHERE company_id=? AND counter_id=? AND status IN ('pending','called','serving') ORDER BY queue_priority,queue_sequence");$q->execute([$cid,$staff['counter_id']]);$rows=$q->fetchAll();
$counts=['pending'=>0,'called'=>0,'serving'=>0];foreach($rows as $r)$counts[$r['status']]++;
$current=null;foreach($rows as $r)if(in_array($r['status'],['called','serving'],true)){$current=$r;break;}
page_header('Counter Workspace');
?>
<div class="page-heading"><div><div class="eyebrow"><?=e($staff['department_name'])?> · <?=e($staff['counter_name'])?></div><h1>Welcome, <?=e($staff['full_name'])?></h1><p class="muted">Your counter workspace. Only tokens assigned to this counter are shown.</p></div><span class="pill"><span class="live-dot"></span>Counter active</span></div>
<?php if($msg):?><div class="alert success"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<div class="grid three stats"><div class="card stat"><span>Waiting</span><strong><?=$counts['pending']?></strong></div><div class="card stat"><span>Called</span><strong><?=$counts['called']?></strong></div><div class="card stat"><span>Serving</span><strong><?=$counts['serving']?></strong></div></div>
<div class="grid two staff-work-grid">
<section class="card current-token-card"><div class="eyebrow">CURRENT CUSTOMER</div><?php if($current):?><div class="queue-number"><?=e($current['token_number'])?></div><h2><?=e($current['customer_name'])?></h2><p><?=e($current['customer_mobile'])?></p><span class="pill status-<?=e($current['status'])?>"><?=e($current['status'])?></span><div class="actions"><?php if($current['status']==='called'):?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="token_id" value="<?=$current['id']?>"><button class="btn primary" name="action" value="start">Start serving</button></form><?php elseif($current['status']==='serving'):?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="token_id" value="<?=$current['id']?>"><button class="btn primary" name="action" value="complete">Complete service</button></form><?php endif;?></div><?php else:?><h2>No active customer</h2><p class="muted">Call the next customer when your counter is ready.</p><?php endif;?></section>
<section class="card call-next"><div class="eyebrow">NEXT IN LINE</div><h2>Ready for the next token?</h2><p class="muted">QueueFlow will call the earliest pending token for this counter.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><button class="btn primary full" name="action" value="next" <?=($current?'disabled':'')?>>Call next token →</button></form><p class="tiny muted">Complete or update the current customer before calling another.</p></section>
</div>
<div class="card"><div class="section-title"><h2>Counter queue</h2><span class="pill"><?=count($rows)?> active tokens</span></div><div class="table-wrap"><table><tr><th>Token</th><th>Customer</th><th>Mobile</th><th>Status</th><th>Actions</th></tr>
<?php foreach($rows as $r):?><tr><td><strong><?=e($r['token_number'])?></strong></td><td><?=e($r['customer_name'])?><?php if($r['customer_message']):?><small><?=e($r['customer_message'])?></small><?php endif;?></td><td><?=e($r['customer_mobile'])?></td><td><span class="pill status-<?=e($r['status'])?>"><?=e($r['status'])?></span></td><td><form class="action-form" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="token_id" value="<?=$r['id']?>"><?php if(in_array($r['status'],['pending','called'],true)):?><button class="btn tiny warning" name="action" value="skip">Skip</button><button class="btn tiny danger" name="action" value="noshow">No-show</button><?php endif;?></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="5" class="empty-state">No customers are waiting at your counter.</td></tr><?php endif;?>
</table></div></div>
<?php page_footer(); ?>
