<?php
/* Smarty version 3.1.48, created on 2025-11-02 19:21:37
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/mensaje.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907af4151dde6_99987450',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '050be5035176ccf650e3196e2fe0956bf1c27bc8' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/mensaje.html',
      1 => 1762107690,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907af4151dde6_99987450 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>
 <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20594622696907af4150ae17_32317564', "cuerpo");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_20594622696907af4150ae17_32317564 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_20594622696907af4150ae17_32317564',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


<div class="row">
    <div class="col s12 center">
        <div class="card blue-grey darken-1">
            <div class="card-content white-text center-align">
                <span class="card-title center-align"><?php echo $_smarty_tpl->tpl_vars['titlemessages']->value;?>
</span>
                <p><?php echo $_smarty_tpl->tpl_vars['messages']->value;?>
</p>
            </div>
            <div class="card-action center-align">
                <a href="<?php echo $_smarty_tpl->tpl_vars['linkback']->value;?>
">Volver</a>
            </div>
        </div>
    </div>
</div>

<?php
}
}
/* {/block "cuerpo"} */
}
