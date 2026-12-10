<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:24:10
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchaddtopic.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15589563515cca006ad28bc0-49000497%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '51fff4dd56084019ea9a37dab209a331fc4d71a0' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchaddtopic.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '15589563515cca006ad28bc0-49000497',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
  <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <h3 id='mn-subhd-h3'>Add New SubTopic <?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
  </div> 
  <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <div class='pos-rel' id='TopicDetails'>
      <form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'>
        <input form='AddForm' type='hidden' id='Action' name='Action' value='addtopic' />

        <!--=====PAGE TITLE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
              <label form='AddForm' for="TopicName"><span class="emph vertalignm">New SubTopic Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAddTitle')->value;?>

              </label>
              <input form='AddForm' name='TopicName' id='TopicName' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' maxlength='75' minlength='10' value='' />
						</div>
					</div>
				</div><!--/Page Title-->

        <!--=====PAGE CONTENT=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb10">
              <hr class="mgt15 mgb15" />
							<label form='AddForm' for="TopicDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New SubTopic Content</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAddContent')->value;?>

              </label>
							<textarea form='AddForm' id='TopicDesc' name='TopicDesc' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'];?>
</textarea>
						</div>
					</div>
				</div><!--/Page Content-->

        <!--=====CHOOSE TOPIC=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
              <label form='AddForm' for="TopicGroup" class="mgb10"><span class="fntsz15 lnhgt8 fntwgt5 vertalignm">Choose Related Topic</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAddTopic')->value;?>

              </label>
              <select form='AddForm' name='TopicGroup' class="form-control">
                <option value='0'>None</option>
                <?php  $_smarty_tpl->tpl_vars['myGroup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('groupList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGroup']->key => $_smarty_tpl->tpl_vars['myGroup']->value){
?>
                  <option value='<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupName'];?>
</option>
                <?php }} ?>
              </select>
						</div>
					</div>
				</div><!--/Choose Topic-->

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgt20">
              <button form='AddForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW SUBTOPIC PAGE</button>
						</div>
					</div>
				</div>
			</form>
		</div>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>