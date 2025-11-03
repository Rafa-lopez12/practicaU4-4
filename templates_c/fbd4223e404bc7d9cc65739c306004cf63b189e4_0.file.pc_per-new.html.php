<?php
/* Smarty version 3.1.48, created on 2025-11-02 19:00:33
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-new.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907aa51488307_56009309',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fbd4223e404bc7d9cc65739c306004cf63b189e4' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-new.html',
      1 => 1762110018,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907aa51488307_56009309 (Smarty_Internal_Template $_smarty_tpl) {
?>
<style>
    .form-container {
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

    .form-header {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%);
        padding: 30px;
        border-radius: 15px 15px 0 0;
        margin: 0;
        box-shadow: 0 4px 15px rgba(74, 112, 169, 0.3);
    }

    .form-header h4 {
        color: #EFECE3;
        margin: 0;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .form-body {
        background: white;
        padding: 40px 30px;
        border-radius: 0 0 15px 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }

    .input-field input[type="text"],
    .input-field input[type="password"],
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

    .required-field::after {
        content: ' *';
        color: #8FABD4;
        font-weight: bold;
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
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-submit {
        background: linear-gradient(135deg, #8FABD4 0%, #6a8bb4 100%) !important;
        border-radius: 10px !important;
        padding: 0 30px !important;
        height: 48px !important;
        line-height: 48px !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 15px rgba(143, 171, 212, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .btn-submit:hover {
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

    /* Preview Card */
    .preview-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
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

    .preview-card .card-content {
        padding: 30px;
    }

    .preview-card .card-title {
        color: #4A70A9 !important;
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 1.3rem;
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

    .preview-placeholder {
        text-align: center;
        color: #8FABD4;
    }

    .preview-placeholder i {
        font-size: 80px;
        opacity: 0.5;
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

    /* Responsive */
    @media only screen and (max-width: 992px) {
        .form-body {
            padding: 30px 20px;
        }

        .preview-card {
            position: static;
            margin-top: 30px;
        }
    }

    @media only screen and (max-width: 600px) {
        .form-header {
            padding: 20px;
        }

        .form-header h4 {
            font-size: 1.5rem;
            flex-direction: column;
        }

        .form-body {
            padding: 20px 15px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="row form-container">
    <div class="col s12 m8">
        <form
            action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
"
            method="POST"
            enctype="multipart/form-data"
        >
            <div class="form-header">
                <h4>
                    <i class="material-icons">person_add</i>
                    <?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>

                </h4>
            </div>

            <div class="form-body">
                <input type="hidden" name="opcion" value="<?php echo $_smarty_tpl->tpl_vars['opcion']->value;?>
" />

                <!-- Datos de Acceso -->
                <div class="section-divider">
                    <span>Datos de Acceso</span>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            name="cod"
                            id="cod"
                            type="text"
                            required
                        />
                        <label for="cod" class="required-field">C.I.</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            name="pass"
                            id="pass"
                            type="password"
                            required
                        />
                        <label for="pass" class="required-field">Contraseña</label>
                    </div>
                </div>

                <!-- Datos Personales -->
                <div class="section-divider">
                    <span>Datos Personales</span>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            name="nom"
                            id="nom"
                            type="text"
                            required
                        />
                        <label for="nom" class="required-field">Nombres</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            name="appm"
                            id="appm"
                            type="text"
                            required
                        />
                        <label for="appm" class="required-field">Apellidos</label>
                    </div>
                </div>

                <!-- Datos de Contacto -->
                <div class="section-divider">
                    <span>Datos de Contacto</span>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            name="telf"
                            id="telf"
                            type="text"
                        />
                        <label for="telf">Teléfono</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            name="cel"
                            id="cel"
                            type="text"
                        />
                        <label for="cel">Celular</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input
                            name="email"
                            id="email"
                            type="email"
                            required
                        />
                        <label for="email" class="required-field">Correo Electrónico</label>
                    </div>
                </div>

                <!-- Información Adicional -->
                <div class="section-divider">
                    <span>Información Adicional</span>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input
                            name="prof"
                            id="prof"
                            type="text"
                        />
                        <label for="prof">Profesión</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input
                            name="dir"
                            id="dir"
                            type="text"
                        />
                        <label for="dir">Dirección</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            name="fnac"
                            id="fnac"
                            type="date"
                        />
                        <label for="fnac" class="active">Fecha de Nacimiento</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            name="lnac"
                            id="lnac"
                            type="text"
                        />
                        <label for="lnac">Lugar de Nacimiento</label>
                    </div>
                </div>

                <!-- Fotografía -->
                <div class="section-divider">
                    <span>Fotografía</span>
                </div>

                <div class="row">
                    <div class="col s12">
                        <div class="file-field input-field">
                            <div class="btn waves-effect waves-light">
                                <i class="material-icons left">add_a_photo</i>
                                <span>Elegir Fotografía</span>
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
                                    placeholder="Seleccionar fotografía (opcional)"
                                />
                            </div>
                        </div>
                        <div class="file-info">
                            <i class="material-icons">info</i>
                            <span>Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</span>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="tipo" value="Amigo" />

                <!-- Botones de Acción -->
                <div class="action-buttons">
                    <button
                        class="btn btn-submit waves-effect waves-light"
                        type="submit"
                    >
                        <i class="material-icons left">save</i>
                        Registrar Amigo
                    </button>
                    <a
                        href="gestorAdmPer.php?opcion=1104"
                        class="btn btn-cancel waves-effect waves-light"
                    >
                        <i class="material-icons left">cancel</i>
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Columna de Vista Previa de Fotografía -->
    <div class="col s12 m4">
        <div class="card preview-card" id="previewCard">
            <div class="card-content center-align">
                <span class="card-title">
                    <i class="material-icons left">preview</i>
                    Vista Previa
                </span>
                <div class="photo-preview-container" id="previewContainer">
                    <div class="preview-placeholder" id="placeholder">
                        <i class="material-icons">add_photo_alternate</i>
                        <p>Selecciona una fotografía</p>
                    </div>
                    <img
                        id="imagePreview"
                        src=""
                        alt="Vista previa"
                        style="display: none;"
                    />
                </div>
                <p class="grey-text" id="previewText" style="display: none;">Nueva fotografía</p>
            </div>
        </div>
    </div>
</div>

<?php echo '<script'; ?>
>
    function previewImage(event) {
        var file = event.target.files[0];
        var imagePreview = document.getElementById("imagePreview");
        var placeholder = document.getElementById("placeholder");
        var previewText = document.getElementById("previewText");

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
                imagePreview.style.display = "none";
                placeholder.style.display = "block";
                previewText.style.display = "none";
                return;
            }

            // Validar tamaño (2MB máximo)
            if (file.size > 2097152) {
                M.toast({
                    html: '<i class="material-icons left">error</i>El archivo es muy grande. Máximo 2MB.',
                    classes: "red",
                });
                event.target.value = "";
                imagePreview.style.display = "none";
                placeholder.style.display = "block";
                previewText.style.display = "none";
                return;
            }

            // Mostrar vista previa
            var reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = "block";
                placeholder.style.display = "none";
                previewText.style.display = "block";
                M.toast({ 
                    html: '<i class="material-icons left">check_circle</i>Vista previa cargada', 
                    classes: "green" 
                });
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = "none";
            placeholder.style.display = "block";
            previewText.style.display = "none";
        }
    }
<?php echo '</script'; ?>
><?php }
}
