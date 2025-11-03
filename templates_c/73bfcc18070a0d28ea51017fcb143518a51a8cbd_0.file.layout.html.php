<?php
/* Smarty version 3.1.48, created on 2025-11-02 18:42:24
  from '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/layout.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.48',
  'unifunc' => 'content_6907a610df72c9_19983290',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '73bfcc18070a0d28ea51017fcb143518a51a8cbd' => 
    array (
      0 => '/home/grupo01sa/practicas/u4-4-menu3c/BENJAMIN_LOPEZ_PEREZ/templates/layout.html',
      1 => 1762108933,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6907a610df72c9_19983290 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<html>

<head>
    <title><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <?php echo '<script'; ?>
 src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"><?php echo '</script'; ?>
>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #EFECE3 0%, #f8f6f0 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styles */
        nav {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .nav-wrapper {
            background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%) !important;
            padding: 0 20px;
            transition: all 0.3s ease;
        }

        .brand-logo {
            font-weight: 700;
            font-size: 1.8rem !important;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .brand-logo:hover {
            transform: translateY(-2px);
            text-shadow: 2px 4px 8px rgba(0, 0, 0, 0.3);
        }

        /* Menu Items Animation */
        nav ul li {
            transition: all 0.3s ease;
            position: relative;
        }

        nav ul li::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: #EFECE3;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        nav ul li:hover::after {
            width: 80%;
        }

        nav ul li a {
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0 20px !important;
        }

        nav ul li:hover {
            background: rgba(239, 236, 227, 0.1);
        }

        /* Dropdown Styles - Manteniendo comportamiento original */
        .dropdown-content {
            background: #EFECE3 !important;
            border-radius: 8px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2) !important;
            overflow: hidden;
        }

        .dropdown-content li {
            transition: all 0.3s ease;
        }

        .dropdown-content li:hover {
            background: #8FABD4 !important;
            transform: translateX(5px);
        }

        .dropdown-content li a {
            color: #000000 !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .dropdown-content li:hover a {
            color: #EFECE3 !important;
        }

        /* Nav Content (User Info) */
        .nav-content {
            background: linear-gradient(135deg, #3a5a8f 0%, #2d4770 100%) !important;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-content img.circle {
            border: 3px solid #EFECE3;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            width: 50px;
            height: 50px;
            object-fit: cover;
        }

        .nav-content img.circle:hover {
            transform: scale(1.1) rotate(5deg);
            border-color: #8FABD4;
        }

        .nav-content .name,
        .nav-content .email {
            font-weight: 500;
            margin-left: 15px;
            transition: all 0.3s ease;
        }

        .nav-content .name:hover,
        .nav-content .email:hover {
            color: #8FABD4 !important;
            transform: translateX(3px);
        }

        .nav-content .email img {
            vertical-align: middle;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .nav-content .email:hover img {
            transform: scale(1.1);
        }

        /* Sidenav Styles */
        .sidenav {
            background: linear-gradient(180deg, #4A70A9 0%, #3a5a8f 100%) !important;
            width: 300px !important;
        }

        .sidenav .user-view {
            padding: 30px 20px;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.1) 100%);
        }

        .sidenav .user-view .background img {
            filter: brightness(0.7);
        }

        .sidenav .user-view img.circle {
            width: 80px;
            height: 80px;
            border: 4px solid #EFECE3;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
        }

        .sidenav .user-view:hover img.circle {
            transform: scale(1.05);
        }

        .sidenav li {
            transition: all 0.3s ease;
        }

        .sidenav li:hover {
            background: rgba(143, 171, 212, 0.2) !important;
            transform: translateX(5px);
        }

        .sidenav li a {
            color: #EFECE3 !important;
            font-weight: 500;
            padding: 15px 20px !important;
        }

        /* Main Content */
        .section.container {
            flex: 1;
            background: white;
            border-radius: 16px;
            padding: 40px;
            margin: 30px auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            animation: fadeIn 0.5s ease;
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

        /* Footer Styles */
        .page-footer {
            background: linear-gradient(135deg, #4A70A9 0%, #3a5a8f 100%) !important;
            padding-top: 20px;
            margin-top: auto;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
        }

        .page-footer center {
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 500;
            color: #EFECE3;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .footer-copyright {
            background: #000000 !important;
            padding: 20px 0;
        }

        .footer-copyright img {
            transition: all 0.3s ease;
            margin: 0 5px;
            vertical-align: middle;
        }

        .footer-copyright img:hover {
            transform: scale(1.1) translateY(-3px);
            filter: brightness(1.2);
        }

        .footer-copyright a {
            transition: all 0.3s ease;
        }

        .footer-copyright a:hover {
            color: #8FABD4 !important;
            text-decoration: underline;
        }

        /* Mobile Menu Button */
        .sidenav-trigger {
            transition: all 0.3s ease;
        }

        .sidenav-trigger:hover {
            background: rgba(239, 236, 227, 0.2);
            transform: rotate(90deg);
        }

        /* Responsive Design */
        @media only screen and (max-width: 992px) {
            .brand-logo {
                font-size: 1.5rem !important;
            }

            .section.container {
                padding: 25px;
                margin: 20px;
                border-radius: 12px;
            }

            .nav-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        @media only screen and (max-width: 600px) {
            .brand-logo {
                font-size: 1.2rem !important;
            }

            .section.container {
                padding: 20px;
                margin: 15px;
            }

            .page-footer center {
                font-size: 0.9rem;
                padding: 10px;
            }

            .footer-copyright .container {
                flex-direction: column;
                text-align: center;
            }

            .footer-copyright .left,
            .footer-copyright .right {
                float: none !important;
                display: block;
                margin: 5px 0;
            }

            .footer-copyright .right.hide-on-med-and-down {
                display: none !important;
            }
        }

        /* Loading Animation for Content */
        .section.container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #4A70A9, #8FABD4, #4A70A9);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #EFECE3;
        }

        ::-webkit-scrollbar-thumb {
            background: #4A70A9;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #8FABD4;
        }
    </style>

    <?php echo '<script'; ?>
>
        
        $(function () {
            $(".dropdown-trigger").dropdown({
                hover: true,
                gutter: 0,
                coverTrigger: false
            });

            // Scroll effect for navbar
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('nav').css('box-shadow', '0 6px 30px rgba(0, 0, 0, 0.25)');
                } else {
                    $('nav').css('box-shadow', '0 4px 20px rgba(0, 0, 0, 0.15)');
                }
            });

            // Add smooth hover effect to all links
            $('a').hover(
                function() { $(this).css('opacity', '0.8'); },
                function() { $(this).css('opacity', '1'); }
            );
        });
         
    <?php echo '</script'; ?>
>
</head>

<body>

    <nav>
        <nav class="nav-extended">
            <div class="nav-wrapper">
                <div class="container">
                    <a href="#" class="brand-logo"><?php echo $_smarty_tpl->tpl_vars['titulo']->value;?>
</a>

                    <a href="#" data-target="menu-responsive" class="sidenav-trigger">
                        <i class="material-icons">menu</i>
                    </a>

                    <ul class="right hide-on-med-and-down">
                        <?php
$__section_op1_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['menu']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_op1_0_total = $__section_op1_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_op1'] = new Smarty_Variable(array());
if ($__section_op1_0_total !== 0) {
for ($__section_op1_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] = 0; $__section_op1_0_iteration <= $__section_op1_0_total; $__section_op1_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']++){
?>
                        <li><a class="dropdown-trigger" data-target="submenu-<?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['name'];?>
"
                                href="#"><?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['name'];?>
</a></li>
                        <!-- SubMenu dropdown-->
                        <ul class="dropdown-content blue-text" id="submenu-<?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['name'];?>
">
                            <?php
$__section_op2_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['subMenu']) ? count($_loop) : max(0, (int) $_loop));
$__section_op2_1_total = $__section_op2_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_op2'] = new Smarty_Variable(array());
if ($__section_op2_1_total !== 0) {
for ($__section_op2_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index'] = 0; $__section_op2_1_iteration <= $__section_op2_1_total; $__section_op2_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index']++){
?>
                            <li><a class="blue-text text-darken-4"
                                    href="<?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['subMenu'][(isset($_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index'] : null)]['link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['subMenu'][(isset($_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index'] : null)]['name'];?>
</a></li>
                            <?php
}
}
?>
                        </ul>
                        <?php
}
}
?>
                    </ul>
                </div>
            </div>

            <div class="nav-content hide-on-med-and-down">
                <div style="display: flex; align-items: center;">
                    <a href="#">
                        <img src="images/<?php echo $_smarty_tpl->tpl_vars['foto']->value;?>
" alt="" class="circle responsive-img">
                    </a>
                    <a href="#">
                        <span class="name white-text"><?php echo $_smarty_tpl->tpl_vars['user']->value;?>
</span>
                    </a>
                </div>
                <a href="#" style="display: flex; align-items: center;">
                    <span class="email white-text"><?php echo $_smarty_tpl->tpl_vars['email']->value;?>
</span>
                    <img class="email" border="1" src="images/logo_bol.png" alt="" style="padding: 0 10px; height: 30px;">
                </a>
            </div>
        </nav>
    </nav>

    <!-- Menu Responsive -->
    <ul class="sidenav" id="menu-responsive">
        <li>
            <div class="user-view">
                <div class="background">
                    <img src="images/fondo3.jpg" alt="">
                </div>
                <a href="#">
                    <img src="images/<?php echo $_smarty_tpl->tpl_vars['foto']->value;?>
" alt="" class="circle">
                </a>
                <a href="#">
                    <span class="name white-text"><?php echo $_smarty_tpl->tpl_vars['user']->value;?>
</span>
                </a>
                <a href="#">
                    <span class="email white-text"><?php echo $_smarty_tpl->tpl_vars['email']->value;?>
 <img border="1" src="images/logo_bol.png" alt="" style="height: 20px; vertical-align: middle;"></span>
                </a>
            </div>
        </li>
        <?php
$__section_op1_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['menu']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_op1_2_total = $__section_op1_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_op1'] = new Smarty_Variable(array());
if ($__section_op1_2_total !== 0) {
for ($__section_op1_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] = 0; $__section_op1_2_iteration <= $__section_op1_2_total; $__section_op1_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']++){
?>
        <li><a class="blue darken-4" href="#"><?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['name'];?>
</a></li>
        <!-- SubMenu Responsive-->
        <?php
$__section_op2_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['subMenu']) ? count($_loop) : max(0, (int) $_loop));
$__section_op2_3_total = $__section_op2_3_loop;
$_smarty_tpl->tpl_vars['__smarty_section_op2'] = new Smarty_Variable(array());
if ($__section_op2_3_total !== 0) {
for ($__section_op2_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index'] = 0; $__section_op2_3_iteration <= $__section_op2_3_total; $__section_op2_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index']++){
?>
        <li><a href="<?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['subMenu'][(isset($_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index'] : null)]['link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menu']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op1']->value['index'] : null)]['subMenu'][(isset($_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_op2']->value['index'] : null)]['name'];?>
</a></li>
        <?php
}
}
?>
        <?php
}
}
?>
    </ul>

    <br>
    <div class="section container col12">
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3368325466907a610dec633_16708048', "cuerpo");
?>

    </div>

    <!-- Footer -->
    <footer class="page-footer">
        <center><?php echo $_smarty_tpl->tpl_vars['message']->value;?>
</center>
        <div class="footer-copyright">
            <div class="right hide-on-med-and-down">
                <img border="0" src="images/apache_pb.gif" width="120" height="17" alt="power by APACHE">
                <img border="0" src="images/php-power-micro.png" alt="power by PHP">
                <img border="0" src="images/slonik_m.gif" width="40" height="17" alt="power by PostgreSQL">
            </div>
            <div class="container">
                <a class="grey-text text-lighten-4 left" href="#">© 2025
                    Copyright UAGRM-FICCT | INF513 ("Tecnologia Web")</a>

                <a class="grey-text text-lighten-4 right"
                    href="https://www.tecnoweb.org.bo">https://www.tecnoweb.org.bo</a>
            </div>
        </div>
    </footer>

    <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
>
        
        document.addEventListener('DOMContentLoaded', function () { 
            M.AutoInit();
            
            // Initialize sidenav with smooth animation
            var elems = document.querySelectorAll('.sidenav');
            var instances = M.Sidenav.init(elems, {
                edge: 'left',
                draggable: true
            });
        });
         
    <?php echo '</script'; ?>
>
</body>

</html><?php }
/* {block "cuerpo"} */
class Block_3368325466907a610dec633_16708048 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'cuerpo' => 
  array (
    0 => 'Block_3368325466907a610dec633_16708048',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "cuerpo"} */
}
