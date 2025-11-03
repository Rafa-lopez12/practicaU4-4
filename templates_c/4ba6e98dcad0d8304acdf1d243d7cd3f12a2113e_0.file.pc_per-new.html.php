<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:09:47
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_per-new.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_69079e6b704153_14771272',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4ba6e98dcad0d8304acdf1d243d7cd3f12a2113e' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_per-new.html',
      1 => 1760222655,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69079e6b704153_14771272 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="row">
    <div class="col s12 m8">
        <form
            class="col s12"
            action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
"
            method="POST"
            enctype="multipart/form-data"
        >
            <div class="card-panel blue-grey darken-1 white-text">
                <h4 class="center"><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</h4>
                <input type="hidden" name="opcion" value="<?php echo $_smarty_tpl->tpl_vars['opcion']->value;?>
" />

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="cod"
                            id="cod"
                            type="text"
                            class="validate"
                            required
                        />
                        <label class="white-text" for="cod">C.I. *</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="pass"
                            id="pass"
                            type="password"
                            class="validate"
                            required
                        />
                        <label class="white-text" for="pass"
                            >Contraseña *</label
                        >
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="nom"
                            id="nom"
                            type="text"
                            class="validate"
                            required
                        />
                        <label class="white-text" for="nom">Nombres *</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="appm"
                            id="appm"
                            type="text"
                            class="validate"
                            required
                        />
                        <label class="white-text" for="appm">Apellidos *</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="telf"
                            id="telf"
                            type="text"
                            class="validate"
                        />
                        <label class="white-text" for="telf">Teléfono</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="cel"
                            id="cel"
                            type="text"
                            class="validate"
                        />
                        <label class="white-text" for="cel">Celular</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input
                            class="white-text"
                            name="email"
                            id="email"
                            type="email"
                            class="validate"
                            required
                        />
                        <label class="white-text" for="email"
                            >Correo Electrónico *</label
                        >
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input
                            class="white-text"
                            name="prof"
                            id="prof"
                            type="text"
                            class="validate"
                        />
                        <label class="white-text" for="prof">Profesión</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <input
                            class="white-text"
                            name="dir"
                            id="dir"
                            type="text"
                            class="validate"
                        />
                        <label class="white-text" for="dir">Dirección</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="fnac"
                            id="fnac"
                            type="date"
                            class="validate"
                        />
                        <label class="white-text" for="fnac"
                            >Fecha de Nacimiento</label
                        >
                    </div>

                    <div class="input-field col s12 m6">
                        <input
                            class="white-text"
                            name="lnac"
                            id="lnac"
                            type="text"
                            class="validate"
                        />
                        <label class="white-text" for="lnac"
                            >Lugar de Nacimiento</label
                        >
                    </div>
                </div>

                <!-- Sección de Fotografía -->
                <div class="row">
                    <div class="col s12">
                        <div class="file-field input-field">
                            <div class="btn blue lighten-2">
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
                                    class="file-path validate white-text"
                                    type="text"
                                    placeholder="Seleccionar fotografía (opcional)"
                                />
                            </div>
                        </div>
                        <p class="grey-text text-lighten-1">
                            <i class="material-icons tiny">info</i>
                            Formatos permitidos: JPG, PNG, GIF. Tamaño máximo:
                            2MB
                        </p>
                    </div>
                </div>

                <input type="hidden" name="tipo" value="Amigo" />

                <div class="row">
                    <div class="col s12 center-align">
                        <button
                            class="btn green darken-1 waves-effect waves-light"
                            type="submit"
                        >
                            <i class="material-icons left">person_add</i
                            >Registrar Amigo
                        </button>
                        <a
                            href="gestorAdmPer.php?opcion=1104"
                            class="btn grey waves-effect waves-light"
                        >
                            <i class="material-icons left">cancel</i>Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Columna de Vista Previa de Fotografía -->
    <div class="col s12 m4">
        <div class="card" id="previewCard" style="display: none">
            <div class="card-content center-align">
                <span class="card-title">Vista Previa</span>
                <div class="photo-preview-container" style="margin: 20px 0">
                    <img
                        id="imagePreview"
                        src=""
                        alt="Vista previa"
                        style="
                            max-width: 200px;
                            max-height: 200px;
                            border-radius: 10px;
                            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                        "
                    />
                </div>
                <p class="grey-text">Nueva fotografía</p>
            </div>
        </div>
    </div>
</div>

<?php echo '<script'; ?>
>
    function previewImage(event) {
        const file = event.target.files[0];
        const previewCard = document.getElementById("previewCard");
        const imagePreview = document.getElementById("imagePreview");

        if (file) {
            // Validar tipo de archivo
            const validTypes = [
                "image/jpeg",
                "image/jpg",
                "image/png",
                "image/gif",
            ];
            if (!validTypes.includes(file.type)) {
                M.toast({
                    html: "Tipo de archivo no válido. Use JPG, PNG o GIF.",
                    classes: "red",
                });
                event.target.value = "";
                previewCard.style.display = "none";
                return;
            }

            // Validar tamaño (2MB máximo)
            if (file.size > 2097152) {
                M.toast({
                    html: "El archivo es muy grande. Máximo 2MB.",
                    classes: "red",
                });
                event.target.value = "";
                previewCard.style.display = "none";
                return;
            }

            // Mostrar vista previa
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                previewCard.style.display = "block";
                M.toast({ html: "Vista previa cargada", classes: "green" });
            };
            reader.readAsDataURL(file);
        } else {
            previewCard.style.display = "none";
        }
    }
<?php echo '</script'; ?>
>
<?php }
}
