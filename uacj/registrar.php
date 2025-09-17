<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Registrar</title>
</head>
<body>
    
    <?php
        $conn = new mysqli("localhost", "root", "", "uni");

        if ($conn->connect_error){
            die("Conexion fallida: " .$conn->connect_error);
        }

        $alumnos_query = "SELECT Codigo, Nombre FROM alumnos";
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
                    echo "<option value ='{$alumno['Codigo']}'>{$alumno['Nombre']} (Codigo: {$alumno['Codigo']})</option>";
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
</body>
</html>