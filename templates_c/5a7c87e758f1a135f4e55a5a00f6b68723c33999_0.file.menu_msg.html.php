<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:47:45
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/menu_msg.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907a751a939a8_98768216',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5a7c87e758f1a135f4e55a5a00f6b68723c33999' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/menu_msg.html',
      1 => 1762107693,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907a751a939a8_98768216 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="row">
    <div class="col s12">
        <div class="card blue-grey darken-1">
            <div class="card-content white-text center-align">
                <span class="card-title center-align"><?php echo $_smarty_tpl->tpl_vars['titlemessages']->value;?>
</span>
                <p><?php echo $_smarty_tpl->tpl_vars['messages']->value;?>
</p>
            </div>
            <div class="card-action center-align">
                <a href="<?php echo $_smarty_tpl->tpl_vars['linkbacks']->value;?>
">Volver</a>
            </div>
        </div>
    </div>
</div>
<?php }
}
