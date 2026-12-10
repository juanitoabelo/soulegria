<?php /* Smarty version Smarty3-RC3, created on 2020-01-20 17:52:06
         compiled from "/var/www/html/canopy/views/templates//core/back/viewfeedcuratelistadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4760318425e264b3687df28-23249253%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0bb6749527ed74fab405bca91e07d2d691a866a9' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewfeedcuratelistadmin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '4760318425e264b3687df28-23249253',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_regex_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.regex_replace.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><table id='sorttable' cellspacing='1' class='curate table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Select Feed</th>
			<th>Test Feed</th>
			<th>RSS Feed URL</th>
			<th>Feed Keywords</th>
			<th>Min Char</th>
			<th>Status</th>
		</tr>
	</thead>

	<tbody>
		<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
?>
		<tr>
			<td>
				<a href='#' onclick='return doHelper("ViewFeedCurate<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedCurateID'];?>
","FeedCurate","outer_content",1,"",0);'>View/Edit</a>
				<form id='ViewFeedCurate<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedCurateID'];?>
' name='ViewFeedCurate<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedCurateID'];?>
'>
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' id='FeedCurateID' name='FeedCurateID' value='<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedCurateID'];?>
' />
				</form>
			</td>
			<td><a class="clr-primary" target="_blank" href='/local/feedread/cron/testsingle.php?FeedCurateID=<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedCurateID'];?>
'>Test Link</a></td>
			<td><a class="clr-dgry" target="_blank" href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['RSSURL'];?>
" rel="nofollow"><?php echo smarty_modifier_regex_replace($_smarty_tpl->tpl_vars['myFeed']->value['RSSURL'],'/\w+\:\/\//','');?>
</a></td>
			<td><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myFeed']->value['Keywords']),200);?>
</td>
			<td><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['MinChar'];?>
 Characters</td>
			<td>
        <?php if ($_smarty_tpl->tpl_vars['myFeed']->value['Status']=='Active'){?>
        <span class="clr-success"><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['Status'];?>
</span>
        <?php }else{ ?>
        <span class="clr-warning"><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['Status'];?>
</span>
        <?php }?>
      </td>
		</tr>
		<?php }} ?>
	</tbody>
</table>

<div id="pager" class="pager">
  <form class='form-inline'>
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' />
    <input type='text' class='pagedisplay form-control wdt100' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' />
    <select class='pagesize form-control wdt100'>
      <option selected='selected'  value='10'>10</option>
      <option value='20'>20</option>
      <option value='30'>30</option>
      <option  value='40'>40</option>
    </select>
  </form>
</div>