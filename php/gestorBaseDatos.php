<?php
/*
 * Clase GestorBaseDatos - Capa de Modelo y Persistencia (LaVuelta2026)
 * 
 * Gestiona la conexión con el servidor MySQL, la creación y mantenimiento de la
 * base de datos en Tercera Forma Normal (3FN), la importación de datos desde
 * ficheros heterogéneos (SQL, CSV, JSON y XML), la extracción web mediante scraping
 * y las consultas SQL necesarias para generar las clasificaciones oficiales de LaVuelta 2026.
 *
 * v1 - Jaime Solís Martínez 
 * v2 - B. Cristina Pelayo García-Bustelo
 */

declare(strict_types=1);
require_once 'scraper.php';

class GestorBaseDatos
{
    /* URL base que contiene las clasificaciones para usar en el scraper */
    private string $urlBaseEtapa = "https://www.lavuelta.es/es/clasificaciones/etapa-";

    private string $server;
    private string $username;
    private string $password;
    private string $database;
    /* TODO: Declaración de atributos de la clase */

    public function __construct()
    {
        /* TODO: Inicialización de los atributos de la clase */
        $this->database = "lavuelta2026";
        $this->username = "DBUSERSEW";
        $this->server = "localhost";
        $this->password = "DBPSWDSEW";
    }

    /* Establece una conexión con el servidor de bases de datos MySQL */
    private function conectarServidor(): mysqli
    {
        try {
            return new mysqli($this->server, $this->username, $this->password);
        } catch (mysqli_sql_exception $e) {
            throw new Exception("No se pudo conectar con el servidor de base de datos: " . $e->getMessage());
        }
    }

    /* Establece una conexión con la base de datos */
    private function conectarBaseDatos(): mysqli
    {
        try {
            $conexion = new mysqli($this->server, $this->username, $this->password, $this->database);
            $conexion->set_charset("utf8mb4"); /* Codificación de caracteres para nombres con tildes */
            return $conexion;
        } catch (mysqli_sql_exception $e) {
            throw new Exception("No se pudo conectar con la base de datos '{$this->database}': " . $e->getMessage());
        }
    }

    /* Lee y valida el contenido de un archivo .sql ubicado en la carpeta scripts-SQL */
    private function leerScriptSQL(string $nombreScript): string
    {
        $ruta = __DIR__ . "/scripts-SQL/" . $nombreScript;

        if (!file_exists($ruta)) {
            throw new Exception("No se encuentra el archivo '$ruta'.");
        }

        $contenido = file_get_contents($ruta);
        if ($contenido === false) {
            throw new Exception("No se pudo leer el contenido de '$ruta'.");
        }

        return $contenido;
    }

    /* TODO: Crea la base de datos y todas sus tablas ejecutando el script SQL inicial */
    /* Requiere control de excepciones y finally */
    public function crearBaseDatos(): string
    {
        $db = null;
        try {
            $db = $this->conectarServidor();


            $script = $this->leerScriptSQL("crearBD-Lavuelta2026.sql");
            $consultas = explode(";", $script);

            foreach ($consultas as $consulta) {
                $sql = trim($consulta);

                if ($sql === "") {
                    continue;
                }

                if (!$db->query($sql)) {
                    throw new Exception("Error en la consulta [{$sql}]: " . $db->error);
                }
            }
        } catch (Exception $e) {
            return "Error al crear la base de datos: " . $e->getMessage();
        } finally {
            if ($db !== null) {
                $db->close();
            }
        }
        return "base de datos creada";
    }
    /* TODO: Elimina por completo la base de datos (estructura y datos) ejecutando el script SQL de borrado */
    /* Requiere control de excepciones y finally */
    public function borrarBaseDatos(): string
    {
        $db = null;
        try {
            $db = $this->conectarServidor();


            $script = $this->leerScriptSQL("borrarBD-Lavuelta2026.sql");
            $consultas = explode(";", $script);

            foreach ($consultas as $consulta) {
                $sql = trim($consulta);

                if ($sql === "") {
                    continue;
                }

                if (!$db->query($sql)) {
                    throw new Exception("Error en la consulta [{$sql}]: " . $db->error);
                }
            }
        } catch (Exception $e) {
            return "Error al borrar la base de datos: " . $e->getMessage();
        } finally {
            if ($db !== null) {
                $db->close();
            }
        }
        return "base de datos borrada";
    }

    /* TODO: Vacía el contenido de todas las tablas ejecutando el script SQL de reinicialización */
    /* Es necesario rereactivar las claves foráneas antes de finalizar el método */
    /* Requiere control de excepciones y finally */
    public function inicializarBaseDatos(): string
    {
        $db = null;
        try {
            $db = $this->conectarBaseDatos();


            $script = $this->leerScriptSQL("reinicializarBD-Lavuelta2026.sql");
            $consultas = explode(";", $script);

            foreach ($consultas as $consulta) {
                $sql = trim($consulta);

                if ($sql === "") {
                    continue;
                }

                if (!$db->query($sql)) {
                    throw new Exception("Error en la consulta [{$sql}]: " . $db->error);
                }
            }
        } catch (Exception $e) {
            return "Error al inicializar la base de datos: " . $e->getMessage();
        } finally {
            if ($db !== null) {
                $db->close();
            }
        }
        return "base reinicializada exitosamente";
    }

    /* TODO: Carga la información de las 21 etapas de la carrera desde el archivo en formato CSV (etapas.csv) */
    /* Requiere control de excepciones y finally */
    public function cargarCSV(): string
    {
        $db = null;
        $etapas = null;
        $statement = null;
        try {
            $db = $this->conectarBaseDatos();

            $query = $this->leerScriptSQL("insertarEtapa.sql");
            $query = trim($query);
            $statement = $db->prepare($query);
            $archivo = __DIR__ . "/etapas.csv";

            if (($etapas = fopen($archivo, 'r')) !== false) {
                fgetcsv($etapas, 0, ';'); // saltar cabecera

                while (($etapa = fgetcsv($etapas, 0, ';')) !== false) {
                    if (count($etapa) < 6) {
                        continue;
                    }

                    $num     = trim((string) $etapa[0]);
                    $fecha   = trim((string) $etapa[1]);
                    $salida  = trim((string) $etapa[2]);
                    $llegada = trim((string) $etapa[3]);
                    $km      = preg_replace('/[^0-9.]/', '', str_replace(',', '.', trim((string) $etapa[4])));

                    $statement->bind_param(
                        "sssss",
                        $num,
                        $fecha,
                        $salida,
                        $llegada,
                        $km
                    );
                    $statement->execute();
                }
            } else {
                throw new Exception("No se pudo abrir el archivo CSV '$archivo'.");
            }
        } catch (Exception $e) {
            return "Error al cargar el CSV: " . $e->getMessage();
        } finally {
            if ($statement instanceof mysqli_stmt) {
                $statement->close();
            }
            if (is_resource($etapas)) {
                fclose($etapas);
            }
            if ($db !== null) {
                $db->close();
            }
        }
        return "etapa guardada exitosamente";
    }

    /* TODO: Carga los equipos y sus corredores desde el archivo en formato JSON (lavuelta.json) */
    /* Requiere control de excepciones y finally */
    public function cargarJSON(): string
    {
        $db = null;
        $statementInsertarEquipo = null;
        $statementInsertarCorredor = null;
        try {
            $db = $this->conectarBaseDatos();


            $queryInsertarEquipo = $this->leerScriptSQL("insertarEquipo.sql");
            $queryInsertarEquipo = trim($queryInsertarEquipo);
            $statementInsertarEquipo = $db->prepare($queryInsertarEquipo);

            $queryInsertarCorredor = $this->leerScriptSQL("insertarCorredor.sql");
            $queryInsertarCorredor = trim($queryInsertarCorredor);
            $statementInsertarCorredor = $db->prepare($queryInsertarCorredor);

            $contenido = file_get_contents(__DIR__ . "/../js/lavuelta.json");
            if ($contenido === false) {
                throw new Exception("No se pudo leer lavuelta.json");
            }
            $arrayEquipos = json_decode($contenido, true);
            if (!is_array($arrayEquipos) || !isset($arrayEquipos['equipos'])) {
                throw new Exception("JSON inválido o sin clave 'equipos'.");
            }
            $id = 0;
            foreach ($arrayEquipos['equipos'] as $equipo) {

                $statementInsertarEquipo->bind_param(
                    "sss",
                    $id,
                    $equipo["codigo_uci"],
                    $equipo["nombre"]
                );


                $statementInsertarEquipo->execute();
                foreach ($equipo['corredores'] as $corredor) {
                    $nombreCompleto = $corredor["nombre"] . " " . $corredor["apellidos"];
                    $statementInsertarCorredor->bind_param(
                        "ssss",
                        $corredor["dorsal"],
                        $nombreCompleto,
                        $corredor["nacionalidad_codigo"],
                        $id
                    );

                    $statementInsertarCorredor->execute();
                }
                $id++;
            }
        } catch (Exception $e) {
            return "Error al cargar los corredores y equipos del JSON " . $e->getMessage();
        } finally {

            if ($statementInsertarCorredor !== null) {
                $statementInsertarCorredor->close();
            }

            if ($statementInsertarEquipo !== null) {
                $statementInsertarEquipo->close();
            }

            if ($db !== null) {
                $db->close();
            }
        }
        return "corredores y equipos guardados exitosamente";
    }

    /* TODO: Carga los abandonos de la carrera desde el archivo en formato XML (abandonos.xml) */
    /* Requiere control de excepciones y finally */
    public function cargarXML(): string
    {
        $db = null;
        $statement = null;

        try {
            $db = $this->conectarBaseDatos();


            $query = $this->leerScriptSQL("insertarAbandono.sql");
            $query = trim($query);
            $statement = $db->prepare($query);
            $contenido = file_get_contents(__DIR__ . "/abandonos.xml");
            if ($contenido === false) {
                throw new Exception("No se pudo leer abandonos.xml");
            }
            $xml = new SimpleXMLElement($contenido);


            foreach ($xml->etapa as $etapa) {
                $numero = (int) $etapa['numero'];
                foreach ($etapa->abandono as $abandono) {
                    $dorsal = (int) $abandono['dorsal'];
                    $motivo =  (string) $abandono;
                    $statement->bind_param(
                        "iis",
                        $dorsal,
                        $numero,
                        $motivo

                    );
                    $statement->execute();
                }
            }
        } catch (Exception $e) {
            return "Error al cargar el xml " . $e->getMessage();
        } finally {

            if ($statement !== null) {
                $statement->close();
            }

            if ($db !== null) {
                $db->close();
            }
        }
        return "abandonos guardados exitosamente";
    }

    /* TODO */
    /* Llama al scraper para obtener los corredores clasificados en una etapa concreta */
    /* Para la etapa 21 los datos se leen de etapa21.csv */
    /* Requiere control de excepciones y finally en la lectura del fichero csv */
    private function descargarDatosEtapa(int $numEtapa): array
    {
        $db = null;
        $fichero = null;
        $archivo = null;
        $corredores = [];
        try {

            if ($numEtapa === 21) {
                $archivo = __DIR__ . "/etapa21.csv";

                if (!is_readable($archivo) || ($fichero = fopen($archivo, 'r')) === false) {
                    throw new Exception("No se puede abrir $archivo");
                }

                fgetcsv($fichero, 0, ';'); // saltar cabecera

                while (($fila = fgetcsv($fichero, 0, ';')) !== false) {
                    if (count($fila) < 8) {
                        continue; // línea vacía o incompleta
                    }

                    $corredores[] = (object) [
                        'puesto'       => trim($fila[0]),
                        'dorsal'       => trim($fila[2]),
                        'tiempo'       => trim($fila[4]),
                        'bonificacion' => trim($fila[6]),
                        'penalizacion' => trim($fila[7]),
                    ];
                }
            } else {

                $urlBase = 'https://www.lavuelta.es/es/clasificaciones/etapa-';
                $url = $urlBase . $numEtapa;
                $scraper = new ScraperVuelta($url);
                $corredores = $scraper->procesar();
            }
        } catch (Exception $e) {
            throw new Exception("Error descargar los datos de la etapa " . $e->getMessage());
        } finally {


            if (is_resource($fichero)) {
                fclose($fichero);
            }
            if ($db !== null) {
                $db->close();
            }
        }
        return $corredores;
    }

    /* TODO: Vacía las clasificaciones previas y carga desde la etapa 1 hasta la etapa indicada utilizando el método descargarDatosEtapa */
    /* Se debe configurar el tiempo limite con set_time_limit para evitar el limite de tiempo de PHP para operaciones largas */
    /* Requiere control de excepciones y finally */
    public function obtenerClasificacionEtapas(int $etapa): string
    {
        $db = null;
        $statement = null;
        try {
            $db = $this->conectarBaseDatos();


            $queryVaciar = $this->leerScriptSQL("vaciarClasificacionEtapa.sql");
            $db->execute_query($queryVaciar);
            $query = $this->leerScriptSQL("insertarClasificacionEtapa.sql");
            $query = trim($query);
            $statement = $db->prepare($query);
            for ($i = 1; $i <= $etapa; $i++) {
                $corredoresEtapa = $this->descargarDatosEtapa($i);
                set_time_limit(10);
                foreach ($corredoresEtapa as $corredor) {

                    $dorsal = $corredor->dorsal;
                    $puesto = $corredor->puesto;
                    if ($dorsal === '' || $dorsal === '0' || $puesto === '0') {
                        continue;
                    }
                    $tiempo = $this->tiempoEnSegundos($corredor->tiempo);
                    $bonificacion = $this->tiempoEnSegundos($corredor->bonificacion);
                    $penalizacion = $this->tiempoEnSegundos($corredor->penalizacion);
                    $statement->bind_param(
                        "ssssss",
                        $i,
                        $dorsal,
                        $puesto,
                        $tiempo,
                        $bonificacion,
                        $penalizacion
                    );
                    $statement->execute();
                }
            }
        } catch (Exception $e) {
            throw new Exception(
                "Error en la etapa " . ($i ?? '?') .
                    ", puesto " . ($puesto ?? '?') .
                    ", dorsal '" . ($dorsal ?? '?') . "': " . $e->getMessage()
            );
        } finally {

            if ($statement !== null) {
                $statement->close();
            }
            if ($db !== null) {
                $db->close();
            }
        }

        return "clasificaciones cargadas exitosamente";
    }

    /* TODO: Método que abre una única conexión, detecta cual es la última etapa y devuelve todos los datos de las clasificaciones */
    /* Requiere control de excepciones y finally */
    public function obtenerDatosClasificaciones(): array
    {
        $db = null;
        try {
            $db = $this->conectarBaseDatos();
            $queryUltimaEtapa = $this->leerScriptSQL("consultarUltimaEtapa.sql");
            $resultado = $db->execute_query($queryUltimaEtapa);

            try {
                $fila = $resultado->fetch_assoc();
                $ultimaEtapa = ($fila !== null && $fila['ultima'] !== null) ? (int) $fila['ultima'] : 0;
            } finally {
                $resultado->free();
            }

            if ($ultimaEtapa <= 0) {
                throw new Exception("No se ha cargado aun ninguna etapa");
            }


            return [
                'etapaActual' => $ultimaEtapa,
                'infoEtapa'   => $this->obtenerInfoEtapa($db, $ultimaEtapa),
                'etapa'       => $this->obtenerClasificacionEtapaIndividual($db, $ultimaEtapa),
                'general'     => $this->obtenerClasificacionGeneral($db, $ultimaEtapa),
                'equipos'     => $this->obtenerClasificacionEquipos($db, $ultimaEtapa)
            ];
        } catch (Exception $e) {
            throw new Exception("Error al obtener los datos de las clasificaciones " . $e->getMessage());
        } finally {


            if ($db !== null) {
                $db->close();
            }
        }
    }

    /* TODO: Devuelve el texto ("Salida > Llegada - dd/mm/aaaa") de una etapa concreta */
    private function obtenerInfoEtapa(mysqli $conexion, int $etapa): string
    {
        $db = null;
        $statement = null;
        $resultado = null;
        try {
            $db = $conexion;


            $consulta = $this->leerScriptSQL("consultarInfoEtapa.sql");
            $statement = $db->prepare($consulta);

            $statement->bind_param(
                "i",
                $etapa
            );

            $statement->execute();


            $resultado = $statement->get_result();
            $fila = $resultado->fetch_assoc();

            if ($fila === null) {
                throw new Exception("Error la etapa no se encuentra");
            }
            $salida = $fila['salida'];
            $llegada = $fila['llegada'];
            $fechaRaw = (string) $fila['fecha'];
            $dt = DateTimeImmutable::createFromFormat('Y-m-d', $fechaRaw)
                ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $fechaRaw);

            $fecha = $dt ? $dt->format('d/m/Y') : $fechaRaw;
            return "{$salida} > {$llegada} - {$fecha}";
        } catch (Exception $e) {
            return "Error al obtener el info de la etapa " . $e->getMessage();
        } finally {
            if ($resultado !== null) {
                $resultado->free();
            }
            if ($statement !== null) {
                $statement->close();
            }
        }
    }


    private function obtenerClasificacionEtapaIndividual(mysqli $conexion, int $etapa): array
    {
        $db = null;
        $statement = null;
        $corredores = [];
        try {
            $db = $conexion;


            $consulta = $this->leerScriptSQL("consultarClasificacionEtapa.sql");
            $statement = $db->prepare($consulta);

            $statement->bind_param(
                "i",
                $etapa
            );

            $statement->execute();


            $resultado = $statement->get_result();
            while ($fila = $resultado->fetch_assoc()) {
                $posicion = $fila['posicion'];
                $dorsal = $fila['dorsal'];
                $ciclista = $fila['ciclista'];
                $nacionalidad = $fila['nacionalidad'];
                $nombre = $fila['equipo'];
                $tiempo = $fila['tiempo'];
                $corredores[] = [
                    'posicion'     => $posicion,
                    'dorsal'       => $dorsal,
                    'ciclista'     => $ciclista,
                    'nacionalidad' => $nacionalidad,
                    'equipo'       => $nombre,
                    'tiempo'       => $tiempo
                ];
            }
        } catch (Exception $e) {
            throw new Exception("Error al consultar la clasificación de la etapa: " . $e->getMessage());
        } finally {
            if ($statement !== null) {
                $statement->close();
            }
        }
        return $corredores;
    }

    /* Clasificación general individual acumulada hasta $hastaEtapa */
    private function obtenerClasificacionGeneral(mysqli $conexion, int $hastaEtapa): array
    {
        $db = null;
        $statement = null;
        $resultado = null;
        $corredores = [];
        try {
            $db = $conexion;


            $consulta = $this->leerScriptSQL("consultarClasificacionGeneral.sql");
            $statement = $db->prepare($consulta);

            $statement->bind_param(
                "ii",
                $hastaEtapa,
                $hastaEtapa
            );

            $statement->execute();


            $resultado = $statement->get_result();
            $posicion = 1;
            while ($fila = $resultado->fetch_assoc()) {
                $dorsal = $fila['dorsal'];
                $ciclista = $fila['ciclista'];
                $nacionalidad = $fila['nacionalidad'];
                $nombre = $fila['equipo'];
                $tiempo = $fila['tiempo_total'];
                $corredores[] = [
                    'posicion'     => $posicion,
                    'dorsal'       => $dorsal,
                    'ciclista'     => $ciclista,
                    'nacionalidad' => $nacionalidad,
                    'equipo'       => $nombre,
                    'tiempo'       => $tiempo
                ];
                $posicion++;
            }
        } catch (Exception $e) {
            throw new Exception("Error al consultar la clasificación general: " . $e->getMessage());
        } finally {
            if ($resultado !== null) {
                $resultado->free();
            }
            if ($statement !== null) {
                $statement->close();
            }
        }
        return $corredores;
    }

    /* Clasificación general por equipos hasta $hastaEtapa (suma de los 3 mejores tiempos por etapa) */
    private function obtenerClasificacionEquipos(mysqli $conexion, int $hastaEtapa): array
    {
        $statement = null;
        $resultado = null;

        $equipos = [];
        $datos = [];
        $tiempos = [];

        try {
            $consulta = $this->leerScriptSQL("consultarClasificacionEquipos.sql");
            $statement = $conexion->prepare($consulta);

            $statement->bind_param("i", $hastaEtapa);
            $statement->execute();

            $resultado = $statement->get_result();
            while ($fila = $resultado->fetch_assoc()) {
                $etapa = $fila['etapa'];
                $idEquipo = $fila['id_equipo'];
                $codigo = $fila['codigo_uci'];
                $nombre = $fila['equipo'];
                $tiempo = (int) $fila['tiempo_segundos'];

                $datos[$idEquipo] = [$codigo, $nombre];
                $tiempos[$idEquipo][$etapa][] = $tiempo;
            }

            $etapasConDatos = [];
            foreach ($tiempos as $etapasEquipo) {
                foreach (array_keys($etapasEquipo) as $numEtapa) {
                    $etapasConDatos[$numEtapa] = true;
                }
            }
            $numEtapasEsperadas = count($etapasConDatos);

            $totales = [];
            if ($numEtapasEsperadas > 0) {
                foreach ($tiempos as $idEquipo => $etapas) {
                    $total = 0;
                    $completo = count($etapas) === $numEtapasEsperadas;

                    foreach ($etapas as $lista) {
                        if (count($lista) < 3) {
                            $completo = false;
                        }
                        sort($lista);
                        $total += array_sum(array_slice($lista, 0, 3));
                    }

                    if ($completo) {
                        $totales[$idEquipo] = $total;
                    }
                }
            }
            asort($totales);

            $posicion = 1;
            foreach ($totales as $idEquipo => $total) {
                [$codigo, $nombre] = $datos[$idEquipo];
                $tiempo = sprintf(
                    "%02d:%02d:%02d",
                    intdiv($total, 3600),
                    intdiv($total % 3600, 60),
                    $total % 60
                );
                $equipos[] = [
                    'posicion'   => $posicion,
                    'codigo_uci' => (string) $codigo,
                    'equipo'     => (string) $nombre,
                    'tiempo'     => $tiempo
                ];
                $posicion++;
            }
        } catch (Exception $e) {
            throw new Exception("Error al consultar la clasificación por equipos: " . $e->getMessage());
        } finally {
            if ($resultado instanceof mysqli_result) {
                $resultado->free();
            }
            if ($statement !== null) {
                $statement->close();
            }
        }

        return $equipos;
    }
    /* Convierte cadenas de tiempo ("04h 58' 01''", "B : 10''") a segundos enteros */
    private function tiempoEnSegundos(string $tiempo): int
    {
        $limpio = trim(str_replace(['B :', 'P :', '+', 'h', "''", "'"], ' ', $tiempo));

        if ($limpio === '' || $limpio === '-') {
            return 0;
        }

        $partes = array_map('intval', preg_split('/\s+/', $limpio));

        if (count($partes) === 3) {
            return ($partes[0] * 3600) + ($partes[1] * 60) + $partes[2];
        }
        if (count($partes) === 2) {
            return ($partes[0] * 60) + $partes[1];
        }

        return $partes[0] ?? 0;
    }
} // Fin de la clase GestorBaseDatos
