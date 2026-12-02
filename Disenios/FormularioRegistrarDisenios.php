<h2>Formulario Registrar Diseños</h2>

<form name="formRegistrarDisenios" id="formRegistrarDisenios" action="Disenios/InsertDisenios.php" method="POST">
    <label>Nombre*</label> <br>
    <input type="text" name="txtnombre" id="txtnombre" required />
    <br><br>
    
    <label>Descripción*</label> <br>
    <input type="text" name="txtdescripcion" id="txtdescripcion" required />
    <br><br>
    
    <label>Tipo*</label> <br>
    <input type="text" name="txttipo" id="txttipo" required />
    <br><br>

    <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Registrar Diseño">
</form>