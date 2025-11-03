<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:46:56
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_login.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907a7202cab18_94134483',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '651eed5a47a0d38b43d381c290ea692de112512f' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_login.html',
      1 => 1762109206,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907a7202cab18_94134483 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>
 
<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_17319305796907a72028c1f5_22997079', "cuerpo");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "layout.html");
}
/* {block "cuerpo"} */
class Block_17319305796907a72028c1f5_22997079 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_17319305796907a72028c1f5_22997079',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


<style>
    .login-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        max-width: 450px;
        width: 100%;
        animation: slideUp 0.6s ease;
        position: relative;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%);
        padding: 40px 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .login-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(143, 171, 212, 0.3) 0%, transparent 70%);
        animation: pulse 4s infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            opacity: 0.5;
        }
        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .login-header h4 {
        color: #EFECE3;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }

    .login-icon {
        width: 80px;
        height: 80px;
        background: #EFECE3;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }

    .login-icon i {
        font-size: 40px;
        color: #4A70A9;
    }

    .login-body {
        padding: 40px 30px;
        background: #EFECE3;
    }

    .input-field {
        margin-bottom: 30px;
        position: relative;
    }

    .input-field input[type="text"],
    .input-field input[type="password"] {
        background: white !important;
        border: 2px solid #8FABD4 !important;
        border-radius: 10px !important;
        padding: 15px 20px 15px 50px !important;
        box-shadow: none !important;
        height: auto !important;
        font-size: 1rem !important;
        color: #000000 !important;
        transition: all 0.3s ease !important;
        box-sizing: border-box !important;
        margin: 0 !important;
    }

    .input-field input[type="text"]:focus,
    .input-field input[type="password"]:focus {
        border-color: #4A70A9 !important;
        box-shadow: 0 0 0 3px rgba(74, 112, 169, 0.1) !important;
        background: white !important;
        outline: none !important;
    }

    .input-field label {
        color: #4A70A9 !important;
        font-weight: 500 !important;
        left: 50px !important;
        top: 15px !important;
        font-size: 1rem !important;
        pointer-events: none !important;
    }

    .input-field label.active {
        transform: translateY(-30px) translateX(-50px) scale(0.85) !important;
        background: #EFECE3 !important;
        padding: 0 8px !important;
        color: #4A70A9 !important;
    }

    .input-field input[type="text"]:focus + label,
    .input-field input[type="password"]:focus + label {
        color: #4A70A9 !important;
    }

    .input-icon {
        position: absolute;
        left: 18px;
        top: 15px;
        color: #8FABD4;
        font-size: 20px;
        z-index: 1;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .input-field input:focus ~ .input-icon {
        color: #4A70A9;
        transform: scale(1.1);
    }

    .login-btn {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%) !important;
        border: none !important;
        border-radius: 10px !important;
        padding: 15px 40px !important;
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        letter-spacing: 0.5px !important;
        box-shadow: 0 6px 20px rgba(74, 112, 169, 0.4) !important;
        transition: all 0.3s ease !important;
        width: 100% !important;
        text-transform: none !important;
        color: white !important;
    }

    .login-btn:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 25px rgba(74, 112, 169, 0.5) !important;
        background: linear-gradient(135deg, #3a5a8f 0%, #2d4770 100%) !important;
    }

    .login-btn:active {
        transform: translateY(0) !important;
    }

    .login-footer {
        text-align: center;
        margin-top: 20px;
        color: #4A70A9;
        font-size: 0.9rem;
    }

    .login-footer a {
        color: #4A70A9;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .login-footer a:hover {
        color: #8FABD4;
        text-decoration: underline;
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 15px;
        cursor: pointer;
        color: #8FABD4;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .password-toggle:hover {
        color: #4A70A9;
    }

    @media only screen and (max-width: 600px) {
        .login-card {
            border-radius: 15px;
        }

        .login-header {
            padding: 30px 20px;
        }

        .login-header h4 {
            font-size: 1.6rem;
        }

        .login-icon {
            width: 60px;
            height: 60px;
        }

        .login-icon i {
            font-size: 30px;
        }

        .login-body {
            padding: 30px 20px;
        }

        .input-field input[type="text"],
        .input-field input[type="password"] {
            padding: 12px 15px 12px 45px !important;
        }

        .input-icon {
            left: 15px;
            top: 12px;
            font-size: 18px;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon">
                <i class="material-icons">lock</i>
            </div>
            <h4>Bienvenido</h4>
        </div>
        
        <div class="login-body">
            <form action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
" method="GET">
                <div class="input-field">
                    <i class="material-icons input-icon">person</i>
                    <input
                        name="user"
                        id="user"
                        type="text"
                        required
                    />
                    <label for="user">Usuario</label>
                </div>

                <div class="input-field">
                    <i class="material-icons input-icon">lock_outline</i>
                    <input
                        name="pass"
                        id="pass"
                        type="password"
                        required
                    />
                    <label for="pass">Contraseña</label>
                    <i class="material-icons password-toggle" id="togglePass">visibility</i>
                </div>

                <button class="btn login-btn waves-effect waves-light" type="submit">
                    Ingresar
                    <i class="material-icons right">arrow_forward</i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php echo '<script'; ?>
>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        var togglePass = document.getElementById('togglePass');
        if (togglePass) {
            togglePass.addEventListener('click', function() {
                var passInput = document.getElementById('pass');
                if (passInput.type === 'password') {
                    passInput.type = 'text';
                    this.textContent = 'visibility_off';
                } else {
                    passInput.type = 'password';
                    this.textContent = 'visibility';
                }
            });
        }
    });
<?php echo '</script'; ?>
>

<?php
}
}
/* {/block "cuerpo"} */
}
