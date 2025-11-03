<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:09:12
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_login.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_69079e487f80c6_67239075',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '56407674050c21eb9593cb0bc5e9d019ca7746f3' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_login.html',
      1 => 1760222653,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69079e487f80c6_67239075 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>
 <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1661709469079e487e97c5_42743484', "cuerpo");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_1661709469079e487e97c5_42743484 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_1661709469079e487e97c5_42743484',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


<div class="row">
    <form class="col s12 center" action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
" method="GET">
        <div class="row card-panel blue-grey darken-1 white-text">
            <h4>Ingreso</h4>
            <div class="row center">
                <div class="input-field col s12">
                    <input
                        class="white-text"
                        name="user"
                        id="user"
                        type="text"
                        class="validate"
                        required
                    />
                    <label class="white-text" for="user">Usuario</label>
                </div>

                <div class="input-field col s12">
                    <input
                        class="white-text"
                        name="pass"
                        id="pass"
                        type="password"
                        class="validate"
                        required
                    />
                    <label class="white-text" for="pass">Password</label>
                </div>
            </div>
            <button class="btn blue darken-4" type="submit">Ingresar</button>
        </div>
    </form>
</div>

<?php
}
}
/* {/block "cuerpo"} */
}
