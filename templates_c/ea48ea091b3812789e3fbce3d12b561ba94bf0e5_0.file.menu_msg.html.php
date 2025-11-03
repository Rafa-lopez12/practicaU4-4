<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:09:30
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/menu_msg.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_69079e5a82f020_12803270',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ea48ea091b3812789e3fbce3d12b561ba94bf0e5' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/menu_msg.html',
      1 => 1760222652,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69079e5a82f020_12803270 (Smarty_Internal_Template $_smarty_tpl) {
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
