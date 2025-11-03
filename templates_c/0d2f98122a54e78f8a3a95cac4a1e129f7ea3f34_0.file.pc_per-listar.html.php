<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:09:37
  from '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_per-listar.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_69079e617c95f2_63643974',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0d2f98122a54e78f8a3a95cac4a1e129f7ea3f34' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/IVAN_VELEZ_SOLIZ/templates/pc_per-listar.html',
      1 => 1760222655,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69079e617c95f2_63643974 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="row">
    <div class="col s12">
        <h4><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</h4>

        <?php if ($_SESSION['nivel'] == 2) {?>
        <div class="row">
            <div class="col s12">
                <a href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=<?php echo $_smarty_tpl->tpl_vars['nuevo']->value;?>
" class="btn green">
                    <i class="material-icons left">person_add</i>Nuevo Amigo
                </a>
            </div>
        </div>
        <?php }?>

        <!-- Buscador -->
        <div class="row">
            <div class="input-field col s12 m6">
                <input
                    id="search"
                    type="text"
                    onkeyup="filtrarAmigos()"
                    placeholder="Buscar por nombre, apellido o email..."
                />
                <label for="search">Buscar Amigos</label>
                <i class="material-icons prefix">search</i>
            </div>
        </div>

        <!-- Vista de Cards para móviles y tablets -->
        <div class="hide-on-large-only">
            <?php
$__section_pos_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['amigos']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_pos_0_total = $__section_pos_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_pos'] = new Smarty_Variable(array());
if ($__section_pos_0_total !== 0) {
for ($__section_pos_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] = 0; $__section_pos_0_iteration <= $__section_pos_0_total; $__section_pos_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']++){
?>
            <div
                class="card amigo-card"
                data-search="<?php echo mb_strtolower($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'], 'UTF-8');?>
 <?php echo mb_strtolower($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_appm'], 'UTF-8');?>
 <?php echo mb_strtolower($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_email'], 'UTF-8');?>
"
            >
                <div class="card-content">
                    <div class="row valign-wrapper">
                        <div class="col s3">
                            <img
                                src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] && $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] != 'default.jpg') {
echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'];
} else { ?>default.jpg<?php }?>"
                                alt="Foto de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                                class="circle responsive-img"
                                style="
                                    width: 60px;
                                    height: 60px;
                                    object-fit: cover;
                                "
                            />
                        </div>
                        <div class="col s9">
                            <h6 class="black-text">
                                <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_appm'];?>
 <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'];?>

                            </h6>
                            <p class="grey-text">
                                <i class="material-icons tiny">email</i>
                                <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_email'];?>
<br />
                                <i class="material-icons tiny">phone</i>
                                <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cel'];?>

                            </p>
                        </div>
                    </div>
                </div>
                <div class="card-action">
                    <a
                        href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=1102&cod=<?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
"
                        class="btn-flat blue-text"
                    >
                        <i class="material-icons left">edit</i>Modificar
                    </a>
                </div>
            </div>
            <?php
}
}
?>
        </div>

        <!-- Vista de Tabla para escritorio -->
        <div class="hide-on-med-and-down">
            <table class="striped highlight responsive-table" id="amigosTable">
                <thead>
                    <tr>
                        <th>Fotografía</th>
                        <th>C.I.</th>
                        <th>Nombre Completo</th>
                        <th>Teléfono</th>
                        <th>Celular</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$__section_pos_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['amigos']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_pos_1_total = $__section_pos_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_pos'] = new Smarty_Variable(array());
if ($__section_pos_1_total !== 0) {
for ($__section_pos_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] = 0; $__section_pos_1_iteration <= $__section_pos_1_total; $__section_pos_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']++){
?>
                    <tr
                        class="amigo-row"
                        data-search="<?php echo mb_strtolower($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'], 'UTF-8');?>
 <?php echo mb_strtolower($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_appm'], 'UTF-8');?>
 <?php echo mb_strtolower($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_email'], 'UTF-8');?>
"
                    >
                        <td>
                            <img
                                src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] && $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] != 'default.jpg') {
echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'];
} else { ?>default.jpg<?php }?>"
                                alt="Foto de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                                class="circle responsive-img"
                                style="
                                    width: 40px;
                                    height: 40px;
                                    object-fit: cover;
                                "
                            />
                        </td>
                        <td><?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
</td>
                        <td>
                            <strong
                                ><?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_appm'];?>

                                <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'];?>
</strong
                            >
                        </td>
                        <td>
                            <?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_telf']) {?>
                            <i class="material-icons tiny">phone</i>
                            <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_telf'];?>
 <?php } else { ?>
                            <span class="grey-text">No registrado</span>
                            <?php }?>
                        </td>
                        <td>
                            <?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cel']) {?>
                            <i class="material-icons tiny">smartphone</i>
                            <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cel'];?>
 <?php } else { ?>
                            <span class="grey-text">No registrado</span>
                            <?php }?>
                        </td>
                        <td>
                            <i class="material-icons tiny">email</i>
                            <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_email'];?>

                        </td>
                        <td>
                            <a
                                href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=1102&cod=<?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
"
                                class="btn-small blue lighten-2 tooltipped"
                                data-position="top"
                                data-tooltip="Modificar información"
                            >
                                <i class="material-icons">edit</i>
                            </a>
                        </td>
                    </tr>
                    <?php
}
}
?>
                </tbody>
            </table>
        </div>

        <?php if (!$_smarty_tpl->tpl_vars['amigos']->value || count($_smarty_tpl->tpl_vars['amigos']->value) == 0) {?>
        <div class="card-panel center-align grey lighten-4">
            <h5 class="grey-text">No hay amigos registrados</h5>
            <p class="grey-text">Comienza agregando tu primer contacto.</p>
            <?php if ($_SESSION['nivel'] == 2) {?>
            <a href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=<?php echo $_smarty_tpl->tpl_vars['nuevo']->value;?>
" class="btn green">
                <i class="material-icons left">person_add</i>Agregar Primer
                Amigo
            </a>
            <?php }?>
        </div>
        <?php }?>
    </div>
</div>

<?php echo '<script'; ?>
>
    // Función para filtrar amigos
    function filtrarAmigos() {
        const filtro = document.getElementById("search").value.toLowerCase();

        // Filtrar cards (móvil)
        const cards = document.querySelectorAll(".amigo-card");
        cards.forEach((card) => {
            const searchData = card.getAttribute("data-search");
            if (searchData.includes(filtro)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });

        // Filtrar tabla (escritorio)
        const rows = document.querySelectorAll(".amigo-row");
        rows.forEach((row) => {
            const searchData = row.getAttribute("data-search");
            if (searchData.includes(filtro)) {
                row.style.display = "table-row";
            } else {
                row.style.display = "none";
            }
        });
    }

    // Inicializar componentes de Materialize
    document.addEventListener("DOMContentLoaded", function () {
        // Inicializar tooltips
        M.Tooltip.init(document.querySelectorAll(".tooltipped"));
    });
<?php echo '</script'; ?>
>
<?php }
}
