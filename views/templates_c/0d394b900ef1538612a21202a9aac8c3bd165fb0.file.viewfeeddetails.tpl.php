<?php /* Smarty version Smarty3-RC3, created on 2021-01-27 10:27:42
         compiled from "/srv/www/soulegria/views/templates//core/back/viewfeeddetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16906089846011a28e153633-07008675%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0d394b900ef1538612a21202a9aac8c3bd165fb0' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewfeeddetails.tpl',
      1 => 1608605624,
    ),
  ),
  'nocache_hash' => '16906089846011a28e153633-07008675',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-md-12"><h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
 Section <span class="fntsz18">(ID #<?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedID'];?>
)</span></span></h3></div><div class="content-box-content col-md-12"><form id='EditFeed' name='EditFeed' onsubmit='return doHelper("EditFeed","Feed","outer_content",1,"",0);'><input form='EditFeed' type='hidden' name='Action' value='edit' /><input form='EditFeed' type='hidden' name='FeedID' value='<?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedID'];?>
' /><!-- SECTION URL --><div class="row"><div class="col-md-12"><div class="form-group"><label form='EditFeed' for="FeedURL" class="">Section Page URL</label><span class='fntsz14 form-control'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Section Page</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span></div></div></div><!--/Section URL--><!-- SECTION NAME --><div class="row"><div class="col-md-12"><div class="form-group"><label form='EditFeed' for="EditFeedName" class="">Section Name</label><input form='EditFeed' name='EditFeedName' required='' type='text' class='text-input form-control' value='<?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
' minlength='3' maxlength='25' /></div></div></div><!--/Section Name--><div class="row mgt10"><div class="col-md-12"><div class="form-group"><button form='EditFeed' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
</button></div></div></div></form></div></div>