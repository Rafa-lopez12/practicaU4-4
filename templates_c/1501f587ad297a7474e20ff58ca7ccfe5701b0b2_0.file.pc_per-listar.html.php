<?php
/* Smarty version 3.1.48, created on 2025-11-02 19:14:52
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-listar.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907adac57a1d7_36475468',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1501f587ad297a7474e20ff58ca7ccfe5701b0b2' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/pc_per-listar.html',
      1 => 1762110867,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907adac57a1d7_36475468 (Smarty_Internal_Template $_smarty_tpl) {
?>
<style>
    .friends-header {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%);
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(74, 112, 169, 0.3);
        animation: slideDown 0.6s ease;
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

    .friends-header h4 {
        color: #EFECE3;
        margin: 0 0 20px 0;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .add-friend-btn {
        background: linear-gradient(135deg, #8FABD4 0%, #6a8bb4 100%) !important;
        border-radius: 10px !important;
        box-shadow: 0 4px 15px rgba(143, 171, 212, 0.4) !important;
        transition: all 0.3s ease !important;
    }

    .add-friend-btn:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(143, 171, 212, 0.6) !important;
    }

    /* Buscador Mejorado */
    .search-container {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .search-container .input-field {
        margin: 0;
    }

    .search-container input[type="text"] {
        border: 2px solid #8FABD4 !important;
        border-radius: 10px !important;
        padding: 15px 20px 15px 50px !important;
        height: auto !important;
        box-shadow: none !important;
        transition: all 0.3s ease !important;
        background: #EFECE3 !important;
    }

    .search-container input[type="text"]:focus {
        border-color: #4A70A9 !important;
        box-shadow: 0 0 0 3px rgba(74, 112, 169, 0.1) !important;
        background: white !important;
    }

    .search-container .prefix {
        position: absolute;
        left: 15px;
        top: 12px;
        color: #4A70A9;
        font-size: 24px;
    }

    .search-container label {
        left: 50px !important;
        color: #4A70A9 !important;
    }

    /* Cards para móviles */
    .amigo-card {
        border-radius: 15px !important;
        margin-bottom: 20px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        transition: all 0.3s ease !important;
        border-left: 4px solid #4A70A9 !important;
        animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .amigo-card:hover {
        transform: translateY(-5px) !important;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .amigo-card .card-content {
        padding: 20px !important;
        background: #EFECE3;
    }

    .amigo-card img.circle {
        border: 3px solid #4A70A9;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .amigo-card:hover img.circle {
        transform: scale(1.1);
    }

    .amigo-card h6 {
        font-weight: 600;
        color: #000000;
        margin-bottom: 10px;
    }

    .amigo-card .grey-text {
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 5px 0;
        color: #4A70A9 !important;
    }

    .amigo-card .card-action {
        background: white;
        border-top: 1px solid #8FABD4;
        padding: 15px !important;
    }

    .amigo-card .btn-flat {
        font-weight: 600;
        transition: all 0.3s ease;
        margin-right: 10px;
    }

    .amigo-card .btn-flat.blue-text {
        color: #4A70A9 !important;
    }

    .amigo-card .btn-flat.red-text {
        color: #d32f2f !important;
    }

    .amigo-card .btn-flat:hover {
        background: #EFECE3 !important;
    }

    /* Tabla mejorada */
    .table-container {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        overflow-x: auto;
    }

    table.striped {
        min-width: 100%;
    }

    table.striped thead {
        background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%);
    }

    table.striped thead tr th {
        color: #EFECE3 !important;
        font-weight: 600;
        padding: 15px 8px;
        border: none;
        white-space: nowrap;
        font-size: 0.9rem;
    }

    table.striped tbody tr {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    table.striped tbody tr:hover {
        background: #EFECE3 !important;
        border-left: 4px solid #4A70A9;
        transform: translateX(5px);
    }

    table.striped tbody tr td {
        padding: 12px 8px;
        vertical-align: middle;
        white-space: nowrap;
        font-size: 0.9rem;
    }

    table.striped tbody tr td.photo-cell {
        width: 60px;
        padding: 8px;
    }

    table.striped tbody tr td.id-cell {
        width: 80px;
    }

    table.striped tbody tr td.name-cell {
        min-width: 150px;
    }

    table.striped tbody tr td.phone-cell {
        width: 110px;
    }

    table.striped tbody tr td.email-cell {
        min-width: 180px;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    table.striped tbody tr td.action-cell {
        width: 110px;
        text-align: center;
    }

    table.striped tbody tr td img.circle {
        border: 2px solid #4A70A9;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        width: 35px;
        height: 35px;
    }

    table.striped tbody tr:hover td img.circle {
        transform: scale(1.15);
        border-color: #8FABD4;
    }

    table.striped tbody tr td strong {
        color: #000000;
        font-weight: 600;
    }

    table.striped tbody tr td .material-icons.tiny {
        vertical-align: middle;
        color: #4A70A9;
        margin-right: 5px;
    }

    .btn-small {
        border-radius: 8px !important;
        background: #4A70A9 !important;
        transition: all 0.3s ease !important;
        padding: 0 12px !important;
        height: 32px !important;
        line-height: 32px !important;
        margin-right: 5px !important;
    }

    .btn-small i {
        font-size: 18px !important;
        line-height: 32px !important;
    }

    .btn-small:hover {
        background: #3a5a8f !important;
        transform: translateY(-2px) scale(1.05) !important;
        box-shadow: 0 4px 12px rgba(74, 112, 169, 0.4) !important;
    }

    .btn-delete-small {
        border-radius: 8px !important;
        background: #d32f2f !important;
        transition: all 0.3s ease !important;
        padding: 0 12px !important;
        height: 32px !important;
        line-height: 32px !important;
    }

    .btn-delete-small i {
        font-size: 18px !important;
        line-height: 32px !important;
    }

    .btn-delete-small:hover {
        background: #b71c1c !important;
        transform: translateY(-2px) scale(1.05) !important;
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.4) !important;
    }

    /* Empty state */
    .empty-state {
        background: white !important;
        border-radius: 15px !important;
        padding: 60px 30px !important;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        animation: fadeIn 0.6s ease;
    }

    .empty-state h5 {
        color: #4A70A9 !important;
        font-weight: 600;
    }

    .empty-state p {
        color: #8FABD4 !important;
    }

    .empty-state .btn {
        margin-top: 20px;
        background: #4A70A9 !important;
        border-radius: 10px !important;
    }

    /* Responsive */
    @media only screen and (max-width: 992px) {
        .friends-header {
            padding: 20px;
        }

        .friends-header h4 {
            font-size: 1.8rem;
        }

        .search-container {
            padding: 15px;
        }
    }

    @media only screen and (max-width: 600px) {
        .friends-header h4 {
            font-size: 1.5rem;
        }

        .amigo-card img.circle {
            width: 50px !important;
            height: 50px !important;
        }

        .amigo-card .card-action {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .amigo-card .btn-flat {
            margin-right: 0;
        }
    }
</style>

<div class="row">
    <div class="col s12">
        <div class="friends-header">
            <h4><i class="material-icons left">people</i><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</h4>
            <?php if ($_SESSION['nivel'] == 2) {?>
            <a href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=<?php echo $_smarty_tpl->tpl_vars['nuevo']->value;?>
" class="btn add-friend-btn waves-effect waves-light">
                <i class="material-icons left">person_add</i>Nuevo Amigo
            </a>
            <?php }?>
        </div>

        <!-- Buscador -->
        <div class="search-container">
            <div class="input-field">
                <i class="material-icons prefix">search</i>
                <input
                    id="search"
                    type="text"
                    onkeyup="filtrarAmigos()"
                    placeholder="Buscar por nombre, apellido o email..."
                />
                <label for="search">Buscar Amigos</label>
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
                    <div class="row valign-wrapper" style="margin: 0;">
                        <div class="col s3">
                            <img
                                src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] && $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] != 'default.jpg') {
echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'];
} else { ?>default.jpg<?php }?>"
                                alt="Foto de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                                class="circle responsive-img"
                                style="width: 60px; height: 60px; object-fit: cover;"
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

                            </p>
                            <p class="grey-text">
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
                    <?php if ($_SESSION['nivel'] == 2) {?>
                    <a
                        href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=1103&cod=<?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
"
                        class="btn-flat red-text"
                    >
                        <i class="material-icons left">delete</i>Eliminar
                    </a>
                    <?php }?>
                </div>
            </div>
            <?php
}
}
?>
        </div>

        <!-- Vista de Tabla para escritorio -->
        <div class="hide-on-med-and-down table-container">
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
                        <td class="photo-cell">
                            <img
                                src="<?php echo $_smarty_tpl->tpl_vars['path']->value;?>
images/<?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] && $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'] != 'default.jpg') {
echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_foto'];
} else { ?>default.jpg<?php }?>"
                                alt="Foto de <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'], ENT_QUOTES, 'UTF-8', true);?>
"
                                class="circle responsive-img"
                            />
                        </td>
                        <td class="id-cell"><?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
</td>
                        <td class="name-cell">
                            <strong><?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_appm'];?>
 <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_nom'];?>
</strong>
                        </td>
                        <td class="phone-cell">
                            <?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_telf']) {?>
                            <i class="material-icons tiny">phone</i>
                            <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_telf'];?>

                            <?php } else { ?>
                            <span class="grey-text" style="font-size: 0.8rem;">N/A</span>
                            <?php }?>
                        </td>
                        <td class="phone-cell">
                            <?php if ($_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cel']) {?>
                            <i class="material-icons tiny">smartphone</i>
                            <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cel'];?>

                            <?php } else { ?>
                            <span class="grey-text" style="font-size: 0.8rem;">N/A</span>
                            <?php }?>
                        </td>
                        <td class="email-cell" title="<?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_email'];?>
">
                            <i class="material-icons tiny">email</i>
                            <?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_email'];?>

                        </td>
                        <td class="action-cell">
                            <a
                                href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=1102&cod=<?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
"
                                class="btn-small waves-effect waves-light tooltipped"
                                data-position="top"
                                data-tooltip="Modificar información"
                            >
                                <i class="material-icons">edit</i>
                            </a>
                            <?php if ($_SESSION['nivel'] == 2) {?>
                            <a
                                href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=1103&cod=<?php echo $_smarty_tpl->tpl_vars['amigos']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_pos']->value['index'] : null)]['per_cod'];?>
"
                                class="btn-small btn-delete-small waves-effect waves-light tooltipped"
                                data-position="top"
                                data-tooltip="Eliminar usuario"
                            >
                                <i class="material-icons">delete</i>
                            </a>
                            <?php }?>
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
        <div class="card-panel empty-state">
            <i class="material-icons" style="font-size: 80px; color: #8FABD4;">people_outline</i>
            <h5>No hay amigos registrados</h5>
            <p>Comienza agregando tu primer contacto.</p>
            <?php if ($_SESSION['nivel'] == 2) {?>
            <a href="<?php echo $_smarty_tpl->tpl_vars['gestor']->value;?>
?opcion=<?php echo $_smarty_tpl->tpl_vars['nuevo']->value;?>
" class="btn waves-effect waves-light">
                <i class="material-icons left">person_add</i>Agregar Primer Amigo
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
        var filtro = document.getElementById("search").value.toLowerCase();

        // Filtrar cards (móvil)
        var cards = document.querySelectorAll(".amigo-card");
        cards.forEach(function(card) {
            var searchData = card.getAttribute("data-search");
            if (searchData.includes(filtro)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });

        // Filtrar tabla (escritorio)
        var rows = document.querySelectorAll(".amigo-row");
        rows.forEach(function(row) {
            var searchData = row.getAttribute("data-search");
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
        var tooltips = document.querySelectorAll(".tooltipped");
        M.Tooltip.init(tooltips);

        // Agregar animación escalonada a las cards
        var cards = document.querySelectorAll(".amigo-card");
        cards.forEach(function(card, index) {
            card.style.animationDelay = (index * 0.1) + "s";
        });
    });
<?php echo '</script'; ?>
><?php }
}
