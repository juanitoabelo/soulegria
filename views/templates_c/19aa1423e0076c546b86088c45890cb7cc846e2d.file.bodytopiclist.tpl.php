<?php /* Smarty version Smarty3-RC3, created on 2019-11-19 18:21:33
         compiled from "/var/www/html/canopy/views/templates//core/front/bodytopiclist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20501863595dd4951dae0751-93884470%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '19aa1423e0076c546b86088c45890cb7cc846e2d' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodytopiclist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20501863595dd4951dae0751-93884470',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div class="mh-el page-sidebar single-regular">
	<div class="container">		
		<div class="row">
			<div class="col-12 col-lg-12">
				<div class="main-content">
					<div class="maha-crumbs"><span itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href="/"  itemprop="url"><span itemprop="title">Home</span></a></span> <i class="icon-right-open-mini"></i> <span class="current">Topic List</span></div><!-- .breadcrumbs -->
					<article id="post-2729" class="main-content single-post-box" itemscope="" itemtype="http://schema.org/Article">
						
					</article> 	
					<div class='column' style='width:100%;'>
						<div class='ja-content-main clearfix'>
							<div class='item-page clearfix'>
								<div id="searchboxwrap">
									<div class="searchboxcontent">
										
										
										<hr style="border:0; width:100&; color:#E8E9EA; background-color:#E8E9EA; height:1px; margin:0 0 10px; 0;">

										<?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?>

<div class="box1">
	
	<a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
" style="font-size:18px; color:#485073;"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a>
	<div style="margin:4px 0;">
		
	</div>
	
</div>

<?php }} ?>
										

									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- main end -->				
				</div>
			</div>
		</div>
	</div>
</div>
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>