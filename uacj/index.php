<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Inscripcion</title>
</head>
<body>
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_alumno'])){

            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "uni";

            $conn = new mysqli($servername, $username, $password, $dbname);

            if($conn->connect_error){
                die("La conexion falló" . $conn->connect_error);
            }

            $codigo = $_POST['codigo'];
            $nombre     = $_POST['nombre'];
            $apellidos  = $_POST['apellidos'];
            $edad       = $_POST['edad'];
            $telefono   = $_POST['telefono'];

            $sql = "INSERT INTO `alumnos`(`Codigo`, `Nombre`, `Apellidos`, `Edad`, `Telefono`)
            VALUES('$codigo', '$nombre', '$apellidos','$edad', '$telefono')";

            if($conn->query($sql)=== TRUE){
                echo "<p style='color : green'>El alumno fue agregado</p>";
            }else{
                echo "<p style='color : red'>Error: " . $sql . "<br>" . $conn->error ."</p>";
            }

        }
    ?>

    <form action="" method="POST">
        <h1>Agregar Alumno</h1>
        <label>Codigo</label>
        <input type="text" id="codigo" name="codigo" required><br><br>
        
        <label>Nombre</label>
        <input type="text" id="nombre" name="nombre" required><br><br>
        
        <label>Apellidos</label>
        <input type="text" id="apellidos" name="apellidos" required><br><br>
        
        <label>Edad</label>
        <input type="text" id="edad" name="edad" required><br><br>
        
        <label>Telefono</label>
        <input type="text" id="telefono" name="telefono" required><br><br>

        <input type="submit" name= "agregar_alumno" value= "Agregar alumno">
    
    </form>


    <hr>
        <?php
        $conn = new mysqli("localhost", "root", "", "uni");

        if ($conn->connect_error){
            die("Conexion fallida: " .$conn->connect_error);
        }

        $alumnos_query = "SELECT Codigo, Nombre, Apellidos FROM alumnos";
        $alumnos_result = $conn->query($alumnos_query);

        $carreras_query = "SELECT Codigo, Nombre FROM carreras";
        $carreras_result = $conn->query($carreras_query);

        if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_inscripcion'])) {
            $codigoAlumno = $_POST['alumno'];
            $codigoCarrera = $_POST['carrera'];
            $fecha = date('Y-m-d');


            $sql = "INSERT INTO inscripciones (Fecha, CodigoAlumno, CodigoCarrera)
                VALUES ('$fecha', '$codigoAlumno', '$codigoCarrera')";


            if ($conn->query($sql) === TRUE){
                echo "<p style = 'color: green;'>Inscripcion registrada correctamente</p>";
            }else{
                echo "<p style = 'color: red;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
    ?>

    <form action="" method="POST">
        <h1>Registrar</h1>
        <label for="alumno">Seleccionar al alumno:</label><br>
        <select name = "alumno" id="alumno" required>
            <option value="">Seleccione al alumno</option>
            <?php
                while($alumno = $alumnos_result->fetch_assoc()){
                    echo "<option value ='{$alumno['Codigo']}'>{$alumno['Nombre']} {$alumno['Apellidos']} (Codigo: {$alumno['Codigo']})</option>";
                }
            ?>
        </select><br><br>

        <label for="carrera">Seleccionar la Carrera:</label><br>
        <select name="carrera" id="carrera" required>
            <option value="">Selecciona una carrera</option>
            <?php
                while($carrera = $carreras_result->fetch_assoc()){
                    echo "<option value ='{$carrera['Codigo']}'>{$carrera['Nombre']} (Codigo: {$carrera['Codigo']})</option>";
                }
            ?>
        </select><br><br>

        <input type="submit" name="registrar_inscripcion" value="Registrar Inscripcion">
    </form>
    <?php
        $conn->close();
    ?>
    </hr>
    
</body>
</html>