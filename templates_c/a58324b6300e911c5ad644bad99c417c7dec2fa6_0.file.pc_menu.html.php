<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:09:20
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_menu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_69079e50402db9_98782344',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a58324b6300e911c5ad644bad99c417c7dec2fa6' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_menu.html',
      1 => 1760222653,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69079e50402db9_98782344 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>
 <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_106899962669079e503f02d8_31787463', "cuerpo");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_106899962669079e503f02d8_31787463 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_106899962669079e503f02d8_31787463',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
 <?php echo $_smarty_tpl->tpl_vars['body']->value;?>
 <?php
}
}
/* {/block "cuerpo"} */
}
