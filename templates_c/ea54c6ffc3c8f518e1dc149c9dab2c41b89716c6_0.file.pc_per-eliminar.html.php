<?php
/* Smarty version 3.1.48, created on 2025-11-02 19:15:03
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-eliminar.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907adb70adb16_84249985',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ea54c6ffc3c8f518e1dc149c9dab2c41b89716c6' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-eliminar.html',
      1 => 1762110875,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907adb70adb16_84249985 (Smarty_Internal_Template $_smarty_tpl) {
?>
<style>
    .delete-container {
        animation: fadeIn 0.6s ease;
        max-width: 800px;
        margin: 0 auto;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .delete-header {
        background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
        padding: 30px;
        border-radius: 15px 15px 0 0;
        box-shadow: 0 10px 30px rgba(211, 47, 47, 0.3);
        animation: shake 0.5s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .delete-header h3 {
        color: #EFECE3;
        margin: 0;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .delete-card {
        background: white;
        border-radius: 0 0 15px 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .warning-banner {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: white;
        font-weight: 600;
    }

    .warning-banner i {
        font-size: 32px;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.1); }
    }

    .delete-body {
        padding: 40px 30px;
    }

    .user-info-card {
        background: #EFECE3;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        border-left: 5px solid #d32f2f;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .user-info-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #8FABD4;
    }

    .user-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid #d32f2f;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        object-fit: cover;
    }

    .user-name {
        flex: 1;
    }

    .user-name h4 {
        color: #000000;
        margin: 0 0 5px 0;
        font-weight: 700;
    }

    .user-name .badge {
        display: inline-block;
        background: #4A70A9;
        color: #EFECE3;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .user-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .detail-item i {
        color: #4A70A9;
        font-size: 20px;
    }

    .detail-item .label {
        font-size: 0.8rem;
        color: #8FABD4;
        font-weight: 600;
    }

    .detail-item .value {
        color: #000000;
        font-weight: 500;
    }

    .confirmation-section {
        background: #fff3cd;
        border: 2px solid #ffc107;
        border-radius: 10px;
        padding: 20px;
        margin: 30px 0;
    }

    .confirmation-section h5 {
        color: #856404;
        margin: 0 0 15px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .confirmation-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .confirmation-list li {
        padding: 8px 0 8px 30px;
        position: relative;
        color: #856404;
    }

    .confirmation-list li::before {
        content: '✗';
        position: absolute;
        left: 0;
        color: #d32f2f;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .btn-delete {
        background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%) !important;
        border-radius: 10px !important;
        padding: 0 30px !important;
        height: 48px !important;
        line-height: 48px !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 15px rgba(211, 47, 47, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .btn-delete:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(211, 47, 47, 0.6) !important;
        background: linear-gradient(135deg, #b71c1c 0%, #8b0000 100%) !important;
    }

    .btn-cancel {
        background: #4A70A9 !important;
        border-radius: 10px !important;
        padding: 0 30px !important;
        height: 48px !important;
        line-height: 48px !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 15px rgba(74, 112, 169, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .btn-cancel:hover {
        transform: translateY(-2px) !important;
        background: #3a5a8f !important;
    }

    /* Responsive */
    @media only screen and (max-width: 600px) {
        .delete-header {
            padding: 20px;
        }

        .delete-header h3 {
            font-size: 1.5rem;
            flex-direction: column;
        }

        .delete-body {
            padding: 20px 15px;
        }

        .user-info-header {
            flex-direction: column;
            text-align: center;
        }

        .user-details {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-delete,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="delete-container">
    <div class="delete-header">
        <h3>
            <i class="material-icons">delete_forever</i>
            <?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>

        </h3>
    </div>

    <div class="delete-card">
        <div class="warning-banner">
            <i class="material-icons">warning</i>
            <div>
                <strong>¡ADVERTENCIA!</strong> Esta acción eliminará permanentemente al usuario del sistema.
            </div>
        </div>

        <div class="delete-body">
            <!-- Información del Usuario -->
            <div class="user-info-card">
                <div class="user-info-header">
                    <img
                        class="user-photo"
                        src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['persona']->value['per_foto'] && $_smarty_tpl->tpl_vars['persona']->value['per_foto'] != 'default.jpg') {
echo $_smarty_tpl->tpl_vars['persona']->value['per_foto'];
} else { ?>default.jpg<?php }?>"
                        alt="Foto de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                        onerror="this.src='<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/default.jpg';"
                    />
                    <div class="user-name">
                        <h4><?php echo $_smarty_tpl->tpl_vars['persona']->value['per_appm'];?>
 <?php echo $_smarty_tpl->tpl_vars['persona']->value['per_nom'];?>
</h4>
                        <span class="badge">C.I.: <?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cod'];?>
</span>
                    </div>
                </div>

                <div class="user-details">
                    <?php if ($_smarty_tpl->tpl_vars['persona']->value['per_email']) {?>
                    <div class="detail-item">
                        <i class="material-icons">email</i>
                        <div>
                            <div class="label">Email</div>
                            <div class="value"><?php echo $_smarty_tpl->tpl_vars['persona']->value['per_email'];?>
</div>
                        </div>
                    </div>
                    <?php }?>

                    <?php if ($_smarty_tpl->tpl_vars['persona']->value['per_cel']) {?>
                    <div class="detail-item">
                        <i class="material-icons">smartphone</i>
                        <div>
                            <div class="label">Celular</div>
                            <div class="value"><?php echo $_smarty_tpl->tpl_vars['persona']->value['per_cel'];?>
</div>
                        </div>
                    </div>
                    <?php }?>

                    <?php if ($_smarty_tpl->tpl_vars['persona']->value['per_telf']) {?>
                    <div class="detail-item">
                        <i class="material-icons">phone</i>
                        <div>
                            <div class="label">Teléfono</div>
                            <div class="value"><?php echo $_smarty_tpl->tpl_vars['persona']->value['per_telf'];?>
</div>
                        </div>
                    </div>
                    <?php }?>

                    <?php if ($_smarty_tpl->tpl_vars['persona']->value['per_prof']) {?>
                    <div class="detail-item">
                        <i class="material-icons">work</i>
                        <div>
                            <div class="label">Profesión</div>
                            <div class="value"><?php echo $_smarty_tpl->tpl_vars['persona']->value['per_prof'];?>
</div>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>

            <!-- Confirmación -->
            <div class="confirmation-section">
                <h5>
                    <i class="material-icons">info</i>
                    Al eliminar este usuario se realizarán las siguientes acciones:
                </h5>
                <ul class="confirmation-list">
                    <li>Se eliminará toda la información personal del usuario</li>
                    <li>Se eliminarán sus permisos de acceso al sistema</li>
                    <li>Se eliminará su fotografía de perfil</li>
                    <li>Esta acción NO se puede deshacer</li>
                </ul>
            </div>

            <!-- Formulario de Confirmación -->
            <form method="post" action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
">
                <input type="hidden" name="opcion" value="1103" />
                <input type="hidden" name="cod" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_cod'], ENT_QUOTES, 'UTF-8', true);?>
" />

                <div class="action-buttons">
                    <button class="btn btn-delete waves-effect waves-light" type="submit">
                        <i class="material-icons left">delete_forever</i>
                        Confirmar Eliminación
                    </button>
                    <a href="gestorAdmPer.php?opcion=1104" class="btn btn-cancel waves-effect waves-light">
                        <i class="material-icons left">cancel</i>
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo '<script'; ?>
>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirmación adicional antes de enviar el formulario
        var form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            var confirmacion = confirm('¿Está completamente seguro de eliminar este usuario?\n\nEsta acción es irreversible.');
            if (!confirmacion) {
                e.preventDefault();
            }
        });
    });
<?php echo '</script'; ?>
><?php }
}
