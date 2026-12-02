<?php
// Archivo principal index.php - Proyecto Blooming

// Cargar la conexión global para todos los módulos
include("conexion.php");

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'home';

// Inclusión del menú estático
include("menu.php");

// CONTENIDO DINÁMICO
switch($accion)
{
    /////////////////////////////////////
    // 1. DISEÑOS (Disenios)
    /////////////////////////////////////
    case "verDisenios":
        include("Disenios/listaDisenios.php");
        break;
    case "verFormularioDisenios":
        include("Disenios/FormularioRegistrarDisenios.php");
        break;
    case "eliminarDisenios":
        include("Disenios/DeleteDisenios.php");
        break;
    case "modificarDisenios":
        include("Disenios/FormularioModificarDisenios.php");
        break;

    /////////////////////////////////////
    // 2. COLORES
    /////////////////////////////////////
    case "verColores":
        include("Colores/listaColores.php");
        break;
    case "verFormularioColores":
        include("Colores/FormularioRegistrarColores.php");
        break;
    case "eliminarColores":
        include("Colores/DeleteColores.php");
        break;
    case "modificarColores":
        include("Colores/FormularioModificarColores.php");
        break;

    /////////////////////////////////////
    // 3. MEMBRESIAS
    /////////////////////////////////////
    case "verMembresias":
        include("Membresias/listaMembresias.php");
        break;
    case "verFormularioMembresias":
        include("Membresias/FormularioRegistrarMembresias.php");
        break;
    case "eliminarMembresias":
        include("Membresias/DeleteMembresias.php");
        break;
    case "modificarMembresias":
        include("Membresias/FormularioModificarMembresias.php");
        break;

    /////////////////////////////////////
    // 4. PERSONALIZACIONES
    /////////////////////////////////////
    case "verPersonalizaciones":
        include("Personalizaciones/listaPersonalizaciones.php");
        break;
    case "verFormularioPersonalizaciones":
        include("Personalizaciones/FormularioRegistrarPersonalizaciones.php");
        break;
    case "eliminarPersonalizaciones":
        include("Personalizaciones/DeletePersonalizaciones.php");
        break;
    case "modificarPersonalizaciones":
        include("Personalizaciones/FormularioModificarPersonalizaciones.php");
        break;

    /////////////////////////////////////
    // 5. PROMOCIONES
    /////////////////////////////////////
    case "verPromociones":
        include("Promociones/listaPromociones.php");
        break;
    case "verFormularioPromociones":
        include("Promociones/FormularioRegistrarPromociones.php");
        break;
    case "eliminarPromociones":
        include("Promociones/DeletePromociones.php");
        break;
    case "modificarPromociones":
        include("Promociones/FormularioModificarPromociones.php");
        break;

    /////////////////////////////////////
    // 6. RESEÑAS (Resenias)
    /////////////////////////////////////
    case "verResenias":
        include("Resenias/listaResenias.php");
        break;
    case "verFormularioResenias":
        include("Resenias/FormularioRegistrarResenias.php");
        break;
    case "eliminarResenias":
        include("Resenias/DeleteResenias.php");
        break;
    case "modificarResenias":
        include("Resenias/FormularioModificarResenias.php");
        break;

    /////////////////////////////////////
    // 7. TIPOS RAMOS
    /////////////////////////////////////
    case "verTiposRamos":
        include("Tipos_ramos/listaTiposRamos.php");
        break;
    case "verFormularioTiposRamos":
        include("Tipos_ramos/FormularioRegistrarTiposRamos.php");
        break;
    case "eliminarTiposRamos":
        include("TiposRamos/DeleteTiposRamos.php");
        break;
    case "modificarTiposRamos":
        include("TiposRamos/FormularioModificarTiposRamos.php");
        break;

    /////////////////////////////////////
    // 8. TIPOS VENTA (Tipos_Venta)
    /////////////////////////////////////
    case "verTiposVenta":
    case "verTipos_Venta":
        include("Tipos_Venta/listaTipos_Venta.php");
        break;
    case "verFormularioTiposVenta":
    case "verFormularioTipos_Venta":
        include("Tipos_Venta/FormularioRegistrarTipos_Venta.php");
        break;
    case "eliminarTiposVenta":
    case "eliminarTipos_Venta":
        include("Tipos_Venta/DeleteTipos_Venta.php");
        break;
    case "modificarTiposVenta":
    case "modificarTipos_Venta":
        include("Tipos_Venta/FormularioModificarTipos_Venta.php");
        break;

    /////////////////////////////////////
    // 9. USUARIOS
    /////////////////////////////////////
    case "verUsuarios":
        include("Usuarios/listaUsuarios.php");
        break;
    case "verFormularioUsuarios":
        include("Usuarios/FormularioRegistrarUsuarios.php");
        break;
    case "eliminarUsuarios":
        include("Usuarios/DeleteUsuarios.php");
        break;
    case "modificarUsuarios":
        include("Usuarios/FormularioModificarUsuarios.php");
        break;

    /////////////////////////////////////
    // 10. VENTA DETALLE (Venta_detalle)
    /////////////////////////////////////
    case "verVentaDetalle":
    case "verVentadetalle":
        include("Venta_detalle/listaVentaDetalle.php");
        break;
    case "verFormularioVentaDetalle":
    case "verFormularioVentadetalle":
        include("Venta_detalle/FormularioRegistrarVentaDetalle.php");
        break;
    case "eliminarVentaDetalle":
    case "eliminarVentadetalle":
        include("Venta_detalle/DeleteVentaDetalle.php");
        break;
    case "modificarVentaDetalle":
    case "modificarVentadetalle":
        include("Venta_detalle/FormularioModificarVentaDetalle.php");
        break;

    /////////////////////////////////////
    // VISTA POR DEFECTO
    /////////////////////////////////////
    default:
        include("home.php");
        break;
}

// Inclusión del pie de página estático
include("piedepagina.php");
?>