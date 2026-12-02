<h2>Formulario Registrar Promociones</h2>

<form name="formRegistrarPromociones" id="formRegistrarPromociones" action="Promociones/InsertPromociones.php" method="POST">
    <label>Descripción*</label><br>
    <input type="text" name="txtdescripcion" id="txtdescripcion" required /><br><br>

    <label>Descuento (%)*</label><br>
    <input type="number" step="0.01" name="txtdescuento" id="txtdescuento" required /><br><br>

    <label>Fecha Inicio*</label><br>
    <input type="date" name="txtfecha_inicio" id="txtfecha_inicio" required /><br><br>

    <label>Fecha Fin*</label><br>
    <input type="date" name="txtfecha_fin" id="txtfecha_fin" required /><br><br>

    <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar/Enviar" />
    <a href="index.php?accion=verPromociones">Volver</a>
</form>