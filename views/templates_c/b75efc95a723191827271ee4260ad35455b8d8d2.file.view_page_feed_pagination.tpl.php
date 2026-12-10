<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:02
         compiled from "/var/www/html/soulegria/views/templates/custom/front/view_page_feed_pagination.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2067736779652c01f6f10d41-68472002%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b75efc95a723191827271ee4260ad35455b8d8d2' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/view_page_feed_pagination.tpl',
      1 => 1696912503,
    ),
  ),
  'nocache_hash' => '2067736779652c01f6f10d41-68472002',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_smarty_tpl->getVariable('hasNext')->value||$_smarty_tpl->getVariable('prevPage')->value>=1){?><nav class="section bg-light" aria-label="Blog listings page navigation"><h6 class="text-uppercase text-center font-600 mb-15"><?php if ($_smarty_tpl->getVariable('hasNext')->value){?>View More<?php }else{ ?>View Previous<?php }?></h6><ul class="pagination justify-content-center mb-0"><!-- page #1 --><!-- prev --><?php if ($_smarty_tpl->getVariable('hasNext')->value&&$_smarty_tpl->getVariable('prevPage')->value==0){?><li class="page-item disabled"><a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true"><i class="fad fa-chevron-double-left mr-5"></i>Prev</a></li><!-- page #'s --><li class="page-item active w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/">1</a></li><li class="page-item w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/"><?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
</a></li><!-- next --><li class="page-item"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/">Next<i class="fad fa-chevron-double-right ml-5"></i></a></li><?php }?><!-- /$hasNext and $prevPage eq 0 --><!-- page #2 --><?php if ($_smarty_tpl->getVariable('prevPage')->value==1){?><!-- prev --><li class="page-item"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><i class="fad fa-chevron-double-left mr-5"></i>Prev</a></li><!-- page #'s --><li class="page-item w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
</a></li><li class="page-item active w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/"><?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
</a></li><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><!-- next --><li class="page-item disabled"><a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">Next<i class="fad fa-chevron-double-right ml-5"></i></a></li><?php }else{ ?><li class="page-item w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/"><?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
</a></li><!-- next --><li class="page-item"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/">Next<i class="fad fa-chevron-double-right ml-5"></i></a></li><?php }?><!-- /$hasNext eq 0 --><?php }?><!-- /$prevPage eq 1 --><!-- page #3+ --><?php if ($_smarty_tpl->getVariable('prevPage')->value>1){?><!-- prev --><li class="page-item"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
/"><i class="fad fa-chevron-double-left mr-5"></i>Prev</a></li><!-- page #'s --><li class="page-item w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('prevPage')->value==2){?><?php }else{ ?>page/<?php echo $_smarty_tpl->getVariable('prevPage')->value-1;?>
/<?php }?>"><?php echo $_smarty_tpl->getVariable('prevPage')->value-1;?>
</a></li><li class="page-item w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
/"><?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
</a></li><li class="page-item active w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/"><?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
</a></li><?php if ($_smarty_tpl->getVariable('hasNext')->value){?><li class="page-item w-40px"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/"><?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
</a></li><!-- next --><li class="page-item"><a class="page-link" href="/<?php echo $_smarty_tpl->getVariable('path')->value;?>
/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/">Next<i class="fad fa-chevron-double-right ml-5"></i></a></li><?php }else{ ?><!-- next --><li class="page-item disabled"><a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">Next<i class="fad fa-chevron-double-right ml-5"></i></a></li><?php }?><!-- /$hasNext --><?php }?><!-- /$prevPage gt 1 --></ul></nav><?php }?><!-- /$hasNext or $prevPage gte 1 -->