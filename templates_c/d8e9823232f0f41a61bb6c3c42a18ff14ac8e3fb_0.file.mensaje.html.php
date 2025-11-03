<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:19:14
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/mensaje.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907a0a2df9ab5_83119013',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd8e9823232f0f41a61bb6c3c42a18ff14ac8e3fb' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/mensaje.html',
      1 => 1760222652,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907a0a2df9ab5_83119013 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>
 <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10924939076907a0a2de6527_52128549', "cuerpo");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_10924939076907a0a2de6527_52128549 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_10924939076907a0a2de6527_52128549',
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
