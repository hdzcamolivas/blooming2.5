<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if (isset($_GET['IDDisenio'])) {
    $idDisenio = $_GET['IDDisenio'];
    $query = "SELECT * FROM disenios WHERE IDDisenio = $idDisenio";
    $resultado = mysqli_query($conexionBaseDatos, $query);
    $disenio = mysqli_fetch_assoc($resultado);
}
?>

<h2>Formulario Modificar Diseño</h2>

<form name="formModificarDisenios" id="formModificarDisenios" action="Disenios/UpdateDisenios.php" method="POST">
    <input type="hidden" name="txtIDDisenio" value="<?=$disenio['IDDisenio']?>">

    <label>Nombre*</label> <br>
    <input type="text" name="txtnombre" id="txtnombre" value="<?=$disenio['nombre']?>" required />
    <br><br>
    
    <label>Descripción*</label> <br>
    <input type="text" name="txtdescripcion" id="txtdescripcion" value="<?=$disenio['descripcion']?>" required />
    <br><br>
    
    <label>Tipo*</label> <br>
    <input type="text" name="txttipo" id="txttipo" value="<?=$disenio['tipo']?>" required />
    <br><br>

    <input type="submit" name="btnActualizar" id="btnActualizar" value="Actualizar Diseño">
</form>