<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:16:41
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_per-edit.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907a00993a980_96640354',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cd429614e99cc1fab063d6090f97d65363978dee' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_per-edit.html',
      1 => 1760222654,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907a00993a980_96640354 (Smarty_Internal_Template $_smarty_tpl) {
?><h3><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</h3>
<div class="row">
    <div class="col s12 m8">
        <form
            method="post"
            action="<?php echo $_smarty_tpl->tpl_vars['ps']->value;?>
?opcion=<?php echo $_smarty_tpl->tpl_vars['opcion']->value;?>
"
            enctype="multipart/form-data"
        >
            <input type="hidden" name="cod" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_cod'], ENT_QUOTES, 'UTF-8', true);?>
" />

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

            <!-- Sección de Fotografía -->
            <div class="input-field">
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
                            class="file-path validate"
                            type="text"
                            placeholder="Seleccionar nueva fotografía (opcional)"
                        />
                    </div>
                </div>
                <p class="grey-text text-darken-1">
                    <i class="material-icons tiny">info</i>
                    Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB
                </p>
            </div>

            <button class="btn green" type="submit">
                <i class="material-icons left">save</i>Guardar Cambios
            </button>
            <a href="gestorAdmPer.php?opcion=1104" class="btn grey lighten-1">
                <i class="material-icons left">cancel</i>Cancelar
            </a>
        </form>
    </div>

    <!-- Columna de Vista Previa de Fotografía -->
    <div class="col s12 m4">
        <div class="card">
            <div class="card-content center-align">
                <span class="card-title">Fotografía Actual</span>

                <div class="photo-preview-container" style="margin: 20px 0">
                    <img
                        id="currentPhoto"
                        src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['persona']->value['per_foto'] && $_smarty_tpl->tpl_vars['persona']->value['per_foto'] != 'default.jpg' && $_smarty_tpl->tpl_vars['persona']->value['per_foto'] != '') {
echo $_smarty_tpl->tpl_vars['persona']->value['per_foto'];
} else { ?>default.jpg<?php }?>"
                        alt="Fotografía de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['persona']->value['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                        style="
                            max-width: 200px;
                            max-height: 200px;
                            border-radius: 10px;
                            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                        "
                        onerror="this.src='<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/default.jpg';"
                    />
                </div>
                <p class="grey-text">Fotografía actual del usuario</p>
            </div>
        </div>

        <!-- Previsualización de nueva imagen -->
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
