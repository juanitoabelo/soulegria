<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:23:08
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchaddtopicgroup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15474381125cca002ce41fa2-43049667%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f8042d7e9d39eeef32e358f0a4ce493c16536b3b' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchaddtopicgroup.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '15474381125cca002ce41fa2-43049667',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add New Topic <?php echo $_smarty_tpl->getVariable('TipAdminTopicAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
	</div>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div class='pos-rel' id='TopicDetails'>
			<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'>
				<input form='AddForm' type='hidden' id='Action' name='Action' value='addtopicgroup' />

        <!--=====PAGE TITLE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddForm' for="GroupName"><span class="emph vertalignm">New Topic Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminTopicAddTitle')->value;?>

              </label>
              <input form='AddForm' name='GroupName' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' id='GroupName' maxlength='75' minlength='10' value='' />
						</div>
					</div>
				</div><!--/Page Title-->

        <!--=====PAGE CONTENT=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb30">
							<hr class="mgt15 mgb15" />
              <label form='AddForm' for="GroupDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New Topic Content</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminTopicAddContent')->value;?>

              </label>
							<textarea form='AddForm' id='GroupDesc' name='GroupDesc' class='tinymce form-control hgt300'></textarea>
						</div>
					</div>
				</div><!--/Page Content-->

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='AddForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW TOPIC</button>
						</div>
					</div>
				</div>
			</form>
		</div>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>