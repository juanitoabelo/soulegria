<?php /* Smarty version Smarty3-RC3, created on 2019-04-15 14:54:17
         compiled from "/var/www/html/cdp/views/templates//core/front/bodytopicgroup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4609937275cb4ef793ef343-75607840%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '64ea2c7bd7e6d00d013e2b21dcf53dd8e72d8391' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodytopicgroup.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '4609937275cb4ef793ef343-75607840',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/cdp/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/cdp/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/cdp/views/libs/plugins/modifier.replace.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('TopicPage')->value;?>
<main id="page-content" class="topic"><!-- Page Header --><div id="page-header" class="topic parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgTopic')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgTopic')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="/SearchTopicGroup/<?php echo $_smarty_tpl->getVariable('groupDetails')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
</a></h1><h2 class="headline-2"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('groupDetails')->value['GroupDesc'],true)),180);?>
</h2></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><a class="go-to-section" href="/SearchTopicGroup/<?php echo $_smarty_tpl->getVariable('groupDetails')->value['DomainKey'];?>
/#go-to-section"><i class="fal fa-angle-down"></i></a></div><!-- /#page-header --><!-- featured image mobile --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['FeedImage']!=''){?><div class="container-fluid px-0 hides_992"><div class="row no-gutters"><div class="col-12"><div class="blog-article-thumbnail"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
" title="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
" /></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><?php }else{ ?><?php }?><!--== Page Container ==--><div class="container"><div class="row"><div class="col-12 col-lg-9"><div id="go-to-section"></div><!-- begin article --><article class="blog-article animated fadeInUp duration_1_4"><!-- featured image desktop --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['FeedImage']!=''){?><div class="blog-article-thumbnail shows_992"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
" title="<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
" /></div><?php }?><!-- page details --><div class="blog-article-details"><header><p class="post-title"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
</p><!-- Social Sharing --><div class="socialButtons"><div class="addthis_inline_share_toolbox"></div></div></header><!-- topicgroup content section #1 --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['GroupDesc']!=''){?><section class="group"><div class="row"><div class="col-12"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupDesc'];?>
</div><div class="col-12"><!-- subtopic search results #1 --><div class="subtop_container"><div class="subtopHeading"><i class="fa fa-angle-double-down" aria-hidden="true"></i> More on this Topic <i class="fa fa-angle-double-down" aria-hidden="true"></i></div><?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList1')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?><div class="subtopWrap"><div class="subtopTitle"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a></div><cite><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/<i class="caretDown fa-caret-down"></i></cite><div class="subtopDescrip"><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myTopic']->value['TopicDesc']),0,250);?>
..</div></div><?php }} ?></div><span id="section_two"></span></div><!-- /.col --></div><!-- /.row --></section><?php }?><!-- topicgroup content section #2 --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['Section2']!=''){?><section class="group"><div class="row"><div class="col-12"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section2'];?>
</div><div class="col-12"><!-- subtopic search results #2 --><div class="subtop_container"><div class="subtopHeading"><i class="fa fa-angle-double-down" aria-hidden="true"></i> More on this Topic <i class="fa fa-angle-double-down" aria-hidden="true"></i></div><?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList2')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?><div class="subtopWrap"><div class="subtopTitle"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a></div><cite><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/<i class="caretDown fa-caret-down"></i></cite><div class="subtopDescrip"><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myTopic']->value['TopicDesc']),0,230);?>
..</div></div><?php }} ?></div><span id="section_three"></span></div><!-- /.col --></div><!-- /.row --></section><?php }?><!-- topicgroup content section #3 --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['Section3']!=''){?><section class="group"><div class="row"><div class="col-12"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section3'];?>
</div><div class="col-12"><!-- subtopic search results #3 --><div class="subtop_container"><div class="subtopHeading"><i class="fa fa-angle-double-down" aria-hidden="true"></i> More on this Topic <i class="fa fa-angle-double-down" aria-hidden="true"></i></div><?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList3')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?><div class="subtopWrap"><div class="subtopTitle"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a></div><cite><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/<i class="caretDown fa-caret-down"></i></cite><div class="subtopDescrip"><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myTopic']->value['TopicDesc']),0,250);?>
..</div></div><?php }} ?></div><span id="section_four"></span></div><!-- /.col --></div><!-- /.row --></section><?php }?><!-- topicgroup content section #4 --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['Section4']!=''){?><section class="group"><div class="row"><div class="col-12"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section4'];?>
</div><div class="col-12"><!-- subtopic search results #4 --><div class="subtop_container"><div class="subtopHeading"><i class="fa fa-angle-double-down" aria-hidden="true"></i> More on this Topic <i class="fa fa-angle-double-down" aria-hidden="true"></i></div><?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList4')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?><div class="subtopWrap"><div class="subtopTitle"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a></div><cite><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/<i class="caretDown fa-caret-down"></i></cite><div class="subtopDescrip"><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myTopic']->value['TopicDesc']),0,230);?>
..</div></div><?php }} ?></div><span id="section_five"></span></div><!-- /.col --></div><!-- /.row --></section><?php }?><!-- topicgroup content section #5 --><?php if ($_smarty_tpl->getVariable('groupDetails')->value['Section5']!=''){?><section class="group"><div class="row"><div class="col-12"><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section5'];?>
</div><div class="col-12"><!-- subtopic search results #5 --><div class="subtop_container"><div class="subtopHeading"><i class="fa fa-angle-double-down" aria-hidden="true"></i> More on this Topic <i class="fa fa-angle-double-down" aria-hidden="true"></i></div><?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList5')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?><div class="subtopWrap"><div class="subtopTitle"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a></div><cite><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/<i class="caretDown fa-caret-down"></i></cite><div class="subtopDescrip"><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myTopic']->value['TopicDesc']),0,250);?>
..</div></div><?php }} ?></div></div><!-- /.col --></div><!-- /.row --></section><?php }?></div><!-- /.blog-article-details --></article><!-- /.blog-article --></div><!-- /.col --><!--== Sidebar Widget ==--><aside class="col-12 col-lg-3" itemscope="" itemtype="https://schema.org/WPSideBar"><div style="display:<?php echo $_smarty_tpl->getVariable('TopicFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_topic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sm_topic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('TopicQuoteWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_dailyquote.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></aside><!-- /.col --></div><!-- /.row --></div><!-- /.container --></main><!-- /#page-content -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>