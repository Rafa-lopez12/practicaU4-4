<?php
/*require '../smarty/libs/Smarty.class.php';
   include('gestorDB.php');*/
include('ps_login.php');

class CAdmPer
{
    function showMensaje($titulo, $msg, $hiper)
    {
        //echo "showMensaje($titulo,$msg,$hiper,$pie)<br>";
        $smarty_msg = new Smarty;
        $smarty_msg->compile_check = true;
        $smarty_msg->debugging = false;
        $smarty_msg->assign("titlemessages", $titulo);
        $smarty_msg->assign("messages", $msg);
        $smarty_msg->assign("linkbacks", $hiper);
        #Visualizar la informacion en el TEMPLATE
        return $smarty_msg->fetch('menu_msg.html');
    }

    function procesarFotografia($archivo)
    {
        // Crear directorio si no existe
        $directorioDestino = "images/profiles/";
        if (!file_exists($directorioDestino)) {
            mkdir($directorioDestino, 0755, true);
        }

        // Validar que se haya subido un archivo
        if (!isset($archivo) || $archivo['error'] != UPLOAD_ERR_OK) {
            return 'default.jpg'; // Retornar imagen por defecto
        }

        // Generar nombre único para el archivo
        $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));
        $nombreArchivo = time() . "_" . uniqid() . "." . $extension;
        $rutaCompleta = $directorioDestino . $nombreArchivo;

        // Validar tipo de archivo
        $tiposPermitidos = array("jpg", "jpeg", "png", "gif");
        if (!in_array($extension, $tiposPermitidos)) {
            return 'default.jpg';
        }

        // Validar tamaño (máximo 2MB)
        if ($archivo["size"] > 2097152) {
            return 'default.jpg';
        }

        // Mover archivo al directorio destino
        if (move_uploaded_file($archivo["tmp_name"], $rutaCompleta)) {
            return "profiles/" . $nombreArchivo;
        }

        return 'default.jpg'; // Retornar imagen por defecto si falla
    }

    function ejecutar($op)
    {
        //echo "Opcion =".$op."<br>";
        switch ($op) {
            case 1101: { //aqui se debe realizar la tarea   
                    $smarty = new Smarty;
                    $smarty->compile_check = true;
                    $smarty->debugging = false;
                    $smarty->assign("titulo", "Registrar Amigo");
                    $smarty->assign("ps", "gestorAdmPer.php");
                    $smarty->assign("opcion", "11011");
                    #Visualizar la informacion en el TEMPLATE
                    return $smarty->fetch('pc_per-new.html');
                }
                break;
            case 1102: { //Modificar
                    // Si no se ha enviado el código, mostrar listado para seleccionar
                    $cod = isset($_GET['cod']) ? $_GET['cod'] : '';
                    if (empty($cod)) {
                        // Mostrar listado de usuarios para seleccionar cuál modificar
                        $db = ADONewConnection($GLOBALS['dbdriver']);
                        $db->debug = false;
                        $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);
                        $tipo_usuario = 1;
                        $usuario_actual = '';
                        if (isset($_SESSION['nivel'])) {
                            $tipo_usuario = $_SESSION['nivel'];
                        }
                        if (isset($_SESSION['usuario'])) {
                            $usuario_actual = $_SESSION['usuario'];
                        }
                        if ($tipo_usuario == 2) {
                            // Propietario: puede ver todos
                            $sql = "SELECT per_cod, per_nom, per_appm, per_telf, per_cel, per_email, per_foto, per_prof 
                                    FROM persona 
                                    WHERE per_est = true 
                                    ORDER BY per_appm, per_nom;";
                        } else {
                            // Amigo: personas que comparten grupo con el usuario actual
                            $sql = "SELECT DISTINCT p.per_cod, p.per_nom, p.per_appm, p.per_telf, p.per_cel, p.per_email, p.per_foto, p.per_prof
                                    FROM persona p
                                    JOIN permiso pm ON p.per_cod = pm.per_cod
                                    WHERE pm.grup_cod IN (
                                        SELECT grup_cod FROM permiso WHERE per_cod = '" . $usuario_actual . "'
                                    )
                                    AND p.per_cod <> '" . $usuario_actual . "'
                                    AND p.per_est = true
                                    ORDER BY p.per_appm, p.per_nom;";
                        }
                        $rs = $db->Execute($sql);
                        $db->Close();
                        if ($rs === false) {
                            return $this->showMensaje("Modificar Usuario", "No se pudo obtener la lista de usuarios.", "<a href='gestorAdmPer.php?opcion=1104'>[Volver al listado]</a>");
                        }
                        $usuarios = $rs->GetArray();
                        $smarty = new Smarty;
                        $smarty->compile_check = true;
                        $smarty->debugging = false;
                        $smarty->assign("titulo", "Seleccionar Usuario a Modificar");
                        $smarty->assign("amigos", $usuarios);
                        $smarty->assign("gestor", "gestorAdmPer.php");
                        $smarty->assign("editar", "1102");
                        $smarty->assign("nuevo", "1101");
                        $smarty->assign("tipo_usuario", $tipo_usuario);
                        $smarty->assign("path", $GLOBALS['path']);
                        return $smarty->fetch('pc_per-listar.html');
                    }
                    // Si ya se seleccionó el usuario, mostrar el formulario de edición
                    $db = ADONewConnection($GLOBALS['dbdriver']);
                    $db->debug = false;
                    $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);
                    $sql = "SELECT * FROM persona WHERE per_cod='" . $cod . "';";
                    $rs = $db->Execute($sql);
                    $db->Close();
                    if ($rs === false || $rs->EOF) {
                        return $this->showMensaje("Modificar Usuario", "No se encontró el usuario con código: $cod", "<a href='gestorAdmPer.php?opcion=1102'>[Seleccionar otro usuario]</a>");
                    }
                    $persona = $rs->fields;
                    $tipo_usuario = 1;
                    if (isset($_SESSION['nivel'])) {
                        $tipo_usuario = $_SESSION['nivel'];
                    }
                    $smarty = new Smarty;
                    $smarty->compile_check = true;
                    $smarty->debugging = false;
                    $smarty->assign("titulo", "Modificar Usuario");
                    $smarty->assign("ps", "gestorAdmPer.php");
                    $smarty->assign("opcion", "11021");
                    $smarty->assign("persona", $persona);
                    $smarty->assign("tipo_usuario", $tipo_usuario);
                    $smarty->assign("path", $GLOBALS['path']);
                    return $smarty->fetch('pc_per-edit.html');
                }
                break;
            case 1103: { //Eliminar
                $cod = isset($_GET['cod']) ? $_GET['cod'] : '';
                
                // Si es GET, mostrar formulario de confirmación
                if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($cod)) {
                    // Obtener datos del usuario a eliminar
                    $db = ADONewConnection($GLOBALS['dbdriver']);
                    $db->debug = false;
                    $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);
                    $sql = "SELECT * FROM persona WHERE per_cod='" . $cod . "';";
                    $rs = $db->Execute($sql);
                    $db->Close();
                    
                    if ($rs === false || $rs->EOF) {
                        return $this->showMensaje("Eliminar Usuario", "No se encontró el usuario con código: $cod", "<a href='gestorAdmPer.php?opcion=1104'>[Volver al listado]</a>");
                    }
                    
                    $persona = $rs->fields;
                    $smarty = new Smarty;
                    $smarty->compile_check = true;
                    $smarty->debugging = false;
                    $smarty->assign("titulo", "Eliminar Usuario");
                    $smarty->assign("ps", "gestorAdmPer.php");
                    $smarty->assign("opcion", "1103");
                    $smarty->assign("persona", $persona);
                    $smarty->assign("path", $GLOBALS['path']);
                    return $smarty->fetch('pc_per-eliminar.html');
                }
                
                // Si es POST, ejecutar eliminación
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $cod = $_POST['cod'];
                    
                    $db = ADONewConnection($GLOBALS['dbdriver']);
                    $db->debug = false;
                    $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);
                    
                    // Obtener información de la persona antes de eliminar
                    $sqlInfo = "SELECT per_nom, per_appm, per_foto FROM persona WHERE per_cod='" . $cod . "';";
                    $rsInfo = $db->Execute($sqlInfo);
                    
                    if ($rsInfo === false || $rsInfo->EOF) {
                        $db->Close();
                        return $this->showMensaje("Eliminar Usuario", "No se encontró el usuario", "<a href='gestorAdmPer.php?opcion=1104'>[Volver al listado]</a>");
                    }
                    
                    $nombre = $rsInfo->fields['per_nom'] . " " . $rsInfo->fields['per_appm'];
                    $foto = $rsInfo->fields['per_foto'];
                    
                    // Iniciar transacción
                    $db->BeginTrans();
                    
                    // Eliminar permisos primero (por la clave foránea)
                    $sqlPerm = "DELETE FROM permiso WHERE per_cod='" . $cod . "';";
                    $rsPerm = $db->Execute($sqlPerm);
                    
                    // Opción 1: Eliminación lógica (recomendado - solo marca como inactivo)
                    $sqlPer = "UPDATE persona SET per_est = false, per_update = now() WHERE per_cod='" . $cod . "';";
                    
                    // Opción 2: Eliminación física (descomenta si prefieres eliminar completamente)
                    // $sqlPer = "DELETE FROM persona WHERE per_cod='" . $cod . "';";
                    
                    $rsPer = $db->Execute($sqlPer);
                    
                    if ($rsPerm === false || $rsPer === false) {
                        $db->RollbackTrans();
                        $db->Close();
                        return $this->showMensaje("Eliminar Usuario", "ERROR al eliminar", "Ocurrió un error al eliminar a: " . $nombre . "<br><a href='gestorAdmPer.php?opcion=1104'>[Volver al listado]</a>");
                    } else {
                        $db->CommitTrans();
                        $db->Close();
                        
                        // Eliminar fotografía si no es la default
                        if ($foto != 'default.jpg' && file_exists('images/' . $foto)) {
                            unlink('images/' . $foto);
                        }
                        
                        return $this->showMensaje("Eliminar Usuario", "ELIMINACIÓN EXITOSA", "Se eliminó exitosamente a: " . $nombre . "<br><a href='gestorAdmPer.php?opcion=1104'>[Ver listado]</a>");
                    }
                }
                
                // Si no hay código, mostrar error
                return $this->showMensaje("Eliminar Usuario", "No se especificó el código del usuario", "<a href='gestorAdmPer.php?opcion=1104'>[Volver al listado]</a>");
            }
            break;
            case 1104: { //Listar con fotografías
                    // Verificar permisos
                    $tipo_usuario = isset($_SESSION['nivel']) ? $_SESSION['nivel'] : 1;
                    $usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '';

                    $db = ADONewConnection($GLOBALS['dbdriver']);
                    $db->debug = false;
                    $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);

                    if ($tipo_usuario == 2) {
                        // Propietario: puede ver todos los usuarios
                        $sql = "SELECT per_cod, per_nom, per_appm, per_telf, per_cel, per_email, per_foto, per_prof 
                                FROM persona 
                                WHERE per_est = true 
                                ORDER BY per_appm, per_nom;";
                    } else {
                        // Amigo: solo ve personas del mismo grupo
                        $sql = "SELECT DISTINCT p.per_cod, p.per_nom, p.per_appm, p.per_telf, p.per_cel, p.per_email, p.per_foto, p.per_prof
                                FROM persona p
                                JOIN permiso pm ON p.per_cod = pm.per_cod
                                WHERE pm.grup_cod IN (
                                    SELECT grup_cod FROM permiso WHERE per_cod = '" . $usuario_actual . "'
                                )
                                AND p.per_est = true
                                ORDER BY p.per_appm, p.per_nom;";
                    }

                    $rs = $db->Execute($sql);
                    $db->Close();

                    if ($rs === false) {
                        return $this->showMensaje("Listar Amigos", "ERROR AL LISTAR", "Ocurrió un Error al listar amigos");
                    } else {
                        $amigos = $rs->GetArray();

                        session_start();
                        $smarty = new Smarty;
                        $smarty->compile_check = true;
                        $smarty->debugging = false;
                        $smarty->assign("titulo", "Listado de Amigos");
                        $smarty->assign("amigos", $amigos);
                        $smarty->assign("gestor", "gestorAdmPer.php");
                        $smarty->assign("nuevo", "1101");
                        $smarty->assign("editar", "1102");
                        $smarty->assign("mostrar", "1105");
                        $smarty->assign("tipo_usuario", $tipo_usuario);
                        $smarty->assign("path", $GLOBALS['path']);

                        return $smarty->fetch('pc_per-listar.html');
                    }
                }
                break;
            case 11011: {
                    // Cambiar de $_GET a $_POST para el registro de amigos
                    $cod = $_POST['cod'];
                    $nom = $_POST['nom'];
                    $appm = $_POST['appm'];
                    $prof = $_POST['prof'];
                    $tel = $_POST['telf'];
                    $cel = $_POST['cel'];
                    $email = $_POST['email'];
                    $dir = $_POST['dir'];
                    $fnac = $_POST['fnac'];
                    $lnac = $_POST['lnac'];
                    $tipo = $_POST['tipo'];
                    $pass = $_POST['pass'];

                    // Procesar fotografía si se envió
                    $foto = 'default.jpg'; // Valor por defecto
                    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
                        $foto = $this->procesarFotografia($_FILES['foto']);
                    }

                    // Conectar a la base de datos
                    $db = ADONewConnection($GLOBALS['dbdriver']);
                    $db->debug = false;
                    $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);

                    // Verificar si el código ya existe
                    $sqlCheck = "SELECT per_cod FROM persona WHERE per_cod='$cod';";
                    $rsCheck = $db->Execute($sqlCheck);
                    if (!$rsCheck->EOF) {
                        $db->Close();
                        return $this->showMensaje("Registrar Amigo", "ERROR: El código de persona ya existe", "<a href='gestorAdmPer.php?opcion=1101'>[Intentar con otro código]</a>");
                    }

                    // Insertar persona
                    $sqlper = "INSERT INTO persona VALUES ('$cod', '$nom', '$appm','$prof', '$tel', '$cel', '$email', '$dir', '$fnac', '$lnac', '$foto', true, now(), now() );";

                    // Insertar permiso (grupo 1 = Amigos)
                    $sqlperm = "INSERT INTO permiso VALUES ('$cod',1,'$pass','" . date("Y-m-d") . "','" . date("Y-m-d", strtotime(date("Y-m-d") . "+ 365 days")) . "', true, now(),now());";

                    // Ejecutar ambas consultas en una transacción
                    $db->BeginTrans();
                    $rsper = $db->Execute($sqlper);
                    $rsperm = $db->Execute($sqlperm);

                    if ($rsper === false || $rsperm === false) {
                        $db->RollbackTrans();
                        $db->Close();
                        return $this->showMensaje("Registrar Amigo", "ERROR AL REGISTRAR", "Ocurrió un Error al Registrar: " . $nom . " " . $appm);
                    } else {
                        $db->CommitTrans();
                        $db->Close();
                        $usuario = $nom . " " . $appm;
                        return $this->showMensaje("Registrar Amigo", "REGISTRO EXITOSO", "Se registró exitosamente a: " . $usuario . "<br>Fotografía: " . $foto . "<br><a href='gestorAdmPer.php?opcion=1104'>[Ver listado]</a> <a href='gestorAdmPer.php?opcion=1101'>[Registrar otro]</a>");
                    }
                }
                break;
            case 11021: { // Guardar cambios de edición
                    $cod = $_POST['cod'];
                    $nom = $_POST['nom'];
                    $appm = $_POST['appm'];
                    $prof = $_POST['prof'];
                    $tel = $_POST['telf'];
                    $cel = $_POST['cel'];
                    $email = $_POST['email'];
                    $dir = $_POST['dir'];
                    $fnac = $_POST['fnac'];
                    $lnac = $_POST['lnac'];

                    // Obtener fotografía actual
                    $db = ADONewConnection($GLOBALS['dbdriver']);
                    $db->debug = false;
                    $db->Connect($GLOBALS['dbserver'], $GLOBALS['dbuser'], $GLOBALS['dbpassword'], $GLOBALS['dbname']);
                    $sqlFoto = "SELECT per_foto FROM persona WHERE per_cod='" . $cod . "';";
                    $rsFoto = $db->Execute($sqlFoto);
                    $fotoActual = $rsFoto->fields['per_foto'];

                    // Procesar nueva fotografía si se envió
                    $foto = $fotoActual; // Mantener la fotografía actual por defecto
                    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
                        $nuevaFoto = $this->procesarFotografia($_FILES['foto']);
                        if ($nuevaFoto != 'default.jpg') {
                            $foto = $nuevaFoto;
                            // Eliminar fotografía anterior si no es la default
                            if ($fotoActual != 'default.jpg' && file_exists('images/' . $fotoActual)) {
                                unlink('images/' . $fotoActual);
                            }
                        }
                    }

                    // Actualizar datos en la base de datos
                    $sql = "UPDATE persona SET per_nom='$nom', per_appm='$appm', per_prof='$prof', per_telf='$tel', per_cel='$cel', per_email='$email', per_dir='$dir', per_fnac='$fnac', per_lnac='$lnac', per_foto='$foto', per_update=now() WHERE per_cod='$cod';";
                    $rs = $db->Execute($sql);
                    $db->Close();
                    if ($rs === false) {
                        return $this->showMensaje("Modificar Usuario", "ERROR al guardar cambios", "<a href='gestorAdmPer.php?opcion=1102'>[Volver]</a>");
                    } else {
                        return $this->showMensaje("Modificar Usuario", "Cambios guardados exitosamente (Fotografía: $foto)", "<a href='gestorAdmPer.php?opcion=1104'>[Ver listado]</a>");
                    }
                }
                break;
            default: {
                    print "<pre>";
                    print_r($GLOBALS['_REQUEST']);
                    print "</pre>";
                    $msg = "Fallo en la peticion  ..." . $op;
                    return $msg;
                }
        }
    }
};

/*	print "<pre>";
	print_r($GLOBALS['_REQUEST']);
	print_r($GLOBALS['_SESSION']);
	print "</pre>";*/

$User = new CAdmPer();
$html_out = $User->ejecutar($_REQUEST['opcion']);

$Login = new CLogin();
$Login->setOutputBody($html_out);
$Login->ejecutar();
