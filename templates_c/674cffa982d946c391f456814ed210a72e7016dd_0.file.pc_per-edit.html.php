<?php
/* Smarty version 3.1.48, created on 2025-11-02 19:03:29
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-edit.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907ab014f5811_73492961',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '674cffa982d946c391f456814ed210a72e7016dd' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-edit.html',
      1 => 1762110199,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907ab014f5811_73492961 (Smarty_Internal_Template $_smarty_tpl) {
?>
<style>
    .edit-container {
        animation: fadeIn 0.6s ease;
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

    .edit-header {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(74, 112, 169, 0.3);
    }

    .edit-header h3 {
        color: #EFECE3;
        margin: 0;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .form-card {
        background: white;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }

    .input-field input[type="text"],
    .input-field input[type="email"],
    .input-field input[type="date"] {
        background: #EFECE3 !important;
        border: 2px solid #8FABD4 !important;
        border-radius: 10px !important;
        padding: 15px 20px !important;
        box-shadow: none !important;
        height: auto !important;
        font-size: 1rem !important;
        color: #000000 !important;
        transition: all 0.3s ease !important;
        margin-bottom: 10px !important;
    }

    .input-field input:focus {
        border-color: #4A70A9 !important;
        box-shadow: 0 0 0 3px rgba(74, 112, 169, 0.1) !important;
        background: white !important;
    }

    .input-field label {
        color: #4A70A9 !important;
        font-weight: 500 !important;
        left: 20px !important;
        font-size: 1rem !important;
    }

    .input-field label.active {
        transform: translateY(-35px) translateX(-20px) scale(0.85) !important;
        background: white !important;
        padding: 0 8px !important;
        color: #4A70A9 !important;
    }

    /* Section Dividers */
    .section-divider {
        display: flex;
        align-items: center;
        margin: 30px 0 20px 0;
        gap: 15px;
    }

    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        height: 2px;
        background: linear-gradient(90deg, transparent, #8FABD4, transparent);
    }

    .section-divider span {
        color: #4A70A9;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* File Upload */
    .file-field {
        margin-bottom: 20px;
    }

    .file-field .btn {
        background: linear-gradient(135deg, #8FABD4 0%, #6a8bb4 100%) !important;
        border-radius: 10px !important;
        box-shadow: 0 4px 12px rgba(143, 171, 212, 0.3) !important;
        transition: all 0.3s ease !important;
    }

    .file-field .btn:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 18px rgba(143, 171, 212, 0.5) !important;
    }

    .file-field .file-path {
        background: #EFECE3 !important;
        border: 2px solid #8FABD4 !important;
        border-radius: 10px !important;
        padding: 15px 20px !important;
        color: #000000 !important;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #4A70A9;
        margin-top: 10px;
        padding: 10px;
        background: #EFECE3;
        border-radius: 8px;
    }

    .file-info i {
        font-size: 18px;
    }

    /* Buttons */
    .action-buttons {
        margin-top: 30px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-save {
        background: linear-gradient(135deg, #8FABD4 0%, #6a8bb4 100%) !important;
        border-radius: 10px !important;
        padding: 0 30px !important;
        height: 48px !important;
        line-height: 48px !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 15px rgba(143, 171, 212, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .btn-save:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(143, 171, 212, 0.6) !important;
    }

    .btn-cancel {
        background: #000000 !important;
        border-radius: 10px !important;
        padding: 0 30px !important;
        height: 48px !important;
        line-height: 48px !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3) !important;
        transition: all 0.3s ease !important;
    }

    .btn-cancel:hover {
        transform: translateY(-2px) !important;
        background: #333333 !important;
    }

    /* Photo Cards */
    .photo-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 20px;
        animation: slideIn 0.6s ease;
        position: sticky;
        top: 20px;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .photo-card .card-content {
        padding: 30px;
    }

    .photo-card .card-title {
        color: #4A70A9 !important;
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .photo-preview-container {
        margin: 20px 0;
        padding: 20px;
        background: #EFECE3;
        border-radius: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 200px;
    }

    .photo-preview-container img {
        max-width: 200px;
        max-height: 200px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        border: 4px solid #4A70A9;
        transition: all 0.3s ease;
    }

    .photo-preview-container img:hover {
        transform: scale(1.05);
    }

    .photo-label {
        margin-top: 15px;
        padding: 10px 20px;
        background: #4A70A9;
        color: #EFECE3;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
    }

    .preview-card {
        animation: slideDown 0.5s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Info Badge */
    .info-badge {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%);
        color: #EFECE3;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 4px 12px rgba(74, 112, 169, 0.3);
    }

    .info-badge i {
        font-size: 24px;
    }

    .info-badge .info-content {
        flex: 1;
    }

    .info-badge .info-title {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .info-badge .info-value {
        font-size: 1.1rem;
        font-weight: 700;
    }

    /* Responsive */
    @media only screen and (max-width: 992px) {
        .form-card {
            padding: 30px 20px;
        }

        .photo-card {
            position: static;
            margin-top: 30px;
        }
    }

    @media only screen and (max-width: 600px) {
        .edit-header {
            padding: 20px;
        }

        .edit-header h3 {
            font-size: 1.5rem;
            flex-direction: column;
        }

        .form-card {
            padding: 20px 15px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-save,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="edit-container">
    <div class="edit-header">
        <h3>
            <i class="material-icons">edit</i>
            <?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>

        </h3>
    </div>

    <div class="row">
        <div class="col s12 m8">
            <div class="form-card">
                <!-- Info Badge -->
                <div class="info-badge">
                    <i class="material-icons">badge</i>
                    <div class="info-content">
                        <div class="info-title">Cédula de Identidad</div>
                        <div class="info-value"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_cod'], ENT_QUOTES, 'UTF-8', true);?>
</div>
                    </div>
                </div>

                <form
                    method="post"
                    action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
?opcion=<?php echo $_smarty_tpl->tpl_vars['opcion']->value;?>
"
                    enctype="multipart/form-data"
                >
                    <input type="hidden" name="cod" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_cod'], ENT_QUOTES, 'UTF-8', true);?>
" />

                    <!-- Datos Personales -->
                    <div class="section-divider">
                        <span>Datos Personales</span>
                    </div>

                    <div class="input-field">
                        <input
                            id="per_appm"
                            name="appm"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_appm'], ENT_QUOTES, 'UTF-8', true);?>
"
                            required
                        />
                        <label for="per_appm" class="active">Apellido(s)</label>
                    </div>

                    <div class="input-field">
                        <input
                            id="per_nom"
                            name="nom"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                            required
                        />
                        <label for="per_nom" class="active">Nombre(s)</label>
                    </div>

                    <!-- Datos de Contacto -->
                    <div class="section-divider">
                        <span>Datos de Contacto</span>
                    </div>

                    <div class="input-field">
                        <input
                            id="telf"
                            name="telf"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_telf'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="telf" class="active">Teléfono</label>
                    </div>

                    <div class="input-field">
                        <input
                            id="cel"
                            name="cel"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_cel'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="cel" class="active">Celular</label>
                    </div>

                    <div class="input-field">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_email'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="email" class="active">Correo Electrónico</label>
                    </div>

                    <!-- Información Adicional -->
                    <div class="section-divider">
                        <span>Información Adicional</span>
                    </div>

                    <div class="input-field">
                        <input
                            id="prof"
                            name="prof"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_prof'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="prof" class="active">Profesión</label>
                    </div>

                    <div class="input-field">
                        <input
                            id="dir"
                            name="dir"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_dir'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="dir" class="active">Dirección</label>
                    </div>

                    <div class="input-field">
                        <input
                            id="fnac"
                            name="fnac"
                            type="date"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_fnac'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="fnac" class="active">Fecha Nacimiento</label>
                    </div>

                    <div class="input-field">
                        <input
                            id="lnac"
                            name="lnac"
                            type="text"
                            value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_lnac'], ENT_QUOTES, 'UTF-8', true);?>
"
                        />
                        <label for="lnac" class="active">Lugar Nacimiento</label>
                    </div>

                    <!-- Fotografía -->
                    <div class="section-divider">
                        <span>Actualizar Fotografía</span>
                    </div>

                    <div class="file-field input-field">
                        <div class="btn waves-effect waves-light">
                            <i class="material-icons left">add_a_photo</i>
                            <span>Elegir Nueva Fotografía</span>
                            <input
                                type="file"
                                name="foto"
                                accept="image/*"
                                onchange="previewImage(event)"
                            />
                        </div>
                        <div class="file-path-wrapper">
                            <input
                                class="file-path validate"
                                type="text"
                                placeholder="Seleccionar nueva fotografía (opcional)"
                            />
                        </div>
                    </div>
                    <div class="file-info">
                        <i class="material-icons">info</i>
                        <span>Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</span>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="action-buttons">
                        <button class="btn btn-save waves-effect waves-light" type="submit">
                            <i class="material-icons left">save</i>
                            Guardar Cambios
                        </button>
                        <a href="gestorAdmPer.php?opcion=1104" class="btn btn-cancel waves-effect waves-light">
                            <i class="material-icons left">cancel</i>
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Columna de Vista Previa de Fotografía -->
        <div class="col s12 m4">
            <!-- Fotografía Actual -->
            <div class="card photo-card">
                <div class="card-content center-align">
                    <span class="card-title">
                        <i class="material-icons">person</i>
                        Fotografía Actual
                    </span>

                    <div class="photo-preview-container">
                        <img
                            id="currentPhoto"
                            src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['persona']->value['per_foto'] && $_smarty_tpl->tpl_vars['persona']->value['per_foto'] != 'default.jpg' && $_smarty_tpl->tpl_vars['persona']->value['per_foto'] != '') {
echo $_smarty_tpl->tpl_vars['persona']->value['per_foto'];
} else { ?>default.jpg<?php }?>"
                            alt="Fotografía de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                            onerror="this.src='<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/default.jpg';"
                        />
                    </div>
                    <div class="photo-label">Foto Registrada</div>
                </div>
            </div>

            <!-- Previsualización de nueva imagen -->
            <div class="card photo-card preview-card" id="previewCard" style="display: none;">
                <div class="card-content center-align">
                    <span class="card-title">
                        <i class="material-icons">preview</i>
                        Nueva Fotografía
                    </span>
                    <div class="photo-preview-container">
                        <img
                            id="imagePreview"
                            src=""
                            alt="Vista previa"
                        />
                    </div>
                    <div class="photo-label">Vista Previa</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo '<script'; ?>
>
    function previewImage(event) {
        var file = event.target.files[0];
        var previewCard = document.getElementById("previewCard");
        var imagePreview = document.getElementById("imagePreview");

        if (file) {
            // Validar tipo de archivo
            var validTypes = [
                "image/jpeg",
                "image/jpg",
                "image/png",
                "image/gif",
            ];
            if (!validTypes.includes(file.type)) {
                M.toast({
                    html: '<i class="material-icons left">error</i>Tipo de archivo no válido. Use JPG, PNG o GIF.',
                    classes: "red",
                });
                event.target.value = "";
                previewCard.style.display = "none";
                return;
            }

            // Validar tamaño (2MB máximo)
            if (file.size > 2097152) {
                M.toast({
                    html: '<i class="material-icons left">error</i>El archivo es muy grande. Máximo 2MB.',
                    classes: "red",
                });
                event.target.value = "";
                previewCard.style.display = "none";
                return;
            }

            // Mostrar vista previa
            var reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                previewCard.style.display = "block";
                M.toast({ 
                    html: '<i class="material-icons left">check_circle</i>Nueva fotografía cargada', 
                    classes: "green" 
                });
            };
            reader.readAsDataURL(file);
        } else {
            previewCard.style.display = "none";
        }
    }
<?php echo '</script'; ?>
><?php }
}
