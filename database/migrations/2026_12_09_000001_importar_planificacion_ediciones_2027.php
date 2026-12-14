<?php

use App\Models\Aula;
use App\Models\Curso;
use App\Models\Edicion;
use App\Models\Profesor;
use App\Models\Turno;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Segunda parte de la planificación de ediciones (imagen 2027).
     *
     * Formato de cada fila:
     * [num_curso, cod_especialidad, nombre_curso, aula, turno, f_inicio, f_final, profesor].
     *
     * La migración es idempotente: reutiliza cursos, profesores, aulas y turnos
     * que ya existan y solo crea los que falten.
     */
    /**
     * @return array<int, array{0: string, 1: string, 2: string, 3: string, 4: string, 5: string, 6: string, 7: string}>
     */
    private function datos(): array
    {
        return [
            ['25/2338', 'IFCD37', 'DESARROLLO DE APLICACIONES PARA DISPOSITIVOS MÓVILES', '11', 'M', '2027-01-11', '2027-04-13', 'Sandra León'],
            ['25/2329', 'IFCD26', 'CMS Y E-COMMERCE', '8', 'M', '2027-01-12', '2027-02-08', 'Alberto Arranz Ramos'],
            ['25/2389', 'ELES0108', 'MONTAJE Y MANTENIMIENTO DE INFRAESTRUCTURAS DE TELECOMUNICACIONES EN EDIFICIOS', '7', 'M', '2027-01-12', '2027-04-23', 'Roberto Herrera'],
            ['25/2432', 'IFCD0016', 'CREACIÓN DE VIDEOJUEGOS CON UNREAL ENGINE', '9', 'M', '2027-01-12', '2027-04-27', 'Salvador Marín Sánchez'],
            ['25/2367', 'SSCE02', 'INGLES A2', '8', 'T', '2027-01-12', '2027-02-22', 'Alina Picu'],
            ['25/2426', 'IFCD40', 'DISEÑO DE VIDEOJUEGOS Y CONCEPTUALIZACIÓN', '9', 'T', '2027-01-12', '2027-03-08', 'Alejandro Vélez'],
            ['25/2394', 'IFCT0110', 'OPERACIÓN DE REDES DEPARTAMENTALES', '15', 'M', '2027-01-13', '2027-05-12', 'Daniel del Pozo'],
            ['25/2335', 'IFCD0210', 'DESARROLLO DE APLICACIONES CON TECNOLOGÍA WEB', '3', 'T', '2027-01-14', '2027-05-26', 'Miguel Ángel Romero Pasamontes'],
            ['25/2340', 'IFCD37', 'DESARROLLO DE APLICACIONES PARA DISPOSITIVOS MÓVILES', '11', 'T', '2027-01-14', '2027-04-14', 'Valeriano Moreno'],
            ['25/2317', 'ADGG0208', 'OFIMATICA (MF0233_2:Ofimática)', '6', 'M', '2027-01-21', '2027-03-18', 'Teresa Alonso Moral'],
            ['25/2418', 'IFCT0109', 'SEGURIDAD INFORMATICA', '10', 'T', '2027-01-25', '2027-05-17', 'Silvia Menéndez'],
            ['25/2406', 'IFCD0112', 'PROGRAMACIÓN CON LENGUAJES ORIENTADOS A OBJETOS Y BASES DE DATOS RELACIONALES', '14', 'M', '2027-02-10', '2027-07-16', 'Alberto Yagüe López'],
            ['25/2323', 'IFCT0310', 'ADMINISTRACIÓN DE BASES DE DATOS', '15', 'M', '2027-02-16', '2027-07-09', 'Alberto Arranz Ramos'],
            ['25/2400', 'IFCT142', 'PROCEDIMIENTOS BÁSICOS EN IMPRESIÓN Y DISEÑO 3D', '4', 'T', '2027-02-16', '2027-03-30', 'Pablo Pastor'],
            ['25/2333', 'IFCD0110', 'CONFECCIÓN Y PUBLICACIÓN DE PÁGINAS WEB', '4', 'M', '2027-02-17', '2027-06-10', 'Elena García Cardona'],
            ['25/2377', 'ELES02EXP', 'INSTALACIÓN DE REDES DE TECNOLOGÍA FTTH', '16', 'T', '2027-02-23', '2027-03-18', 'Antonio Taberné'],
            ['25/2440', 'IFCT0073', 'MEJORA TU PRODUCTIVIDAD CON INTELIGENCIA ARTIFICIAL*', '14', 'T', '2027-02-25', '2027-04-01', 'Ángel Panizo'],
            ['25/2368', 'SSCE03', 'INGLES B1', '8', 'T', '2027-02-26', '2027-05-12', 'Alina Picu'],
            ['25/2390', 'IFCT0309', 'MONTAJE Y REPARACIÓN DE SISTEMAS MICROINFORMÁTICOS', '7', 'T', '2027-02-26', '2027-06-22', 'Juan Carlos Cuevas'],
            ['25/2366', 'SSCE02', 'INGLES A2', '8', 'M', '2027-03-10', '2027-04-28', 'Pilar Glez Aragón'],
            ['25/2392', 'IFCT0309', 'MONTAJE Y REPARACIÓN DE SISTEMAS MICROINFORMÁTICOS', '16', 'M', '2027-03-15', '2027-07-07', 'Juan Luis Romero Pozo'],
            ['25/2349', 'IFCD0011', 'DESARROLLO Y VISUALIZACIÓN DE DATOS CON PYTHON', '15', 'T', '2027-03-16', '2027-04-30', 'Antonio Heredia Morante'],
            ['25/2404', 'IFCD0112', 'PROGRAMACIÓN CON LENGUAJES ORIENTADOS A OBJETOS Y BASES DE DATOS RELACIONALES', '6', 'M', '2027-03-30', '2027-09-24', 'Alfonso Javier Gil'],
            ['25/2419', 'IFCT0109', 'SEGURIDAD INFORMATICA', '10', 'M', '2027-03-30', '2027-07-12', 'Eduardo Fernández Lara'],
            ['25/2358', 'IFCT56', 'EXCEL AVANZADO Y POWER BI', '13', 'T', '2027-03-31', '2027-05-11', 'Enrique Martínez García'],
            ['25/2362', 'IFCT0409', 'IMPLANTACIÓN Y GESTIÓN DE ELEMENTOS INFORMÁTICOS - SISTEMAS DOMÓTICOS E INMÓTICOS', '16', 'T', '2027-03-31', '2027-07-28', 'Alejandro Soto'],
            ['25/2320', 'ADGG0208', 'OFIMATICA (MF0233_2:Ofimática)', '3', 'M', '2027-04-06', '2027-06-07', 'Teresa Alonso Moral'],
            ['25/2336', 'IFCD37', 'DESARROLLO DE APLICACIONES PARA DISPOSITIVOS MÓVILES', '11', 'M', '2027-04-15', '2027-07-06', 'Sandra León'],
            ['25/2360', 'IFCD35', 'FLUTTER Y DART', '11', 'T', '2027-04-29', '2027-06-11', 'Julián González Moreno'],
        ];
    }

    /**
     * Nombres que en la base de datos ya existen con otra grafía
     * (nombre abreviado o apellidos incompletos).
     */
    /** @return array<string, string> */
    private function aliasProfesores(): array
    {
        return [
            'salvador marin sanchez' => 'salvador marin',
            'pilar glez aragon' => 'pilar gonzalez aragon',
            'enrique martinez garcia' => 'enrique martinez',
            'eduardo fernandez lara' => 'eduardo fernandez',
        ];
    }

    public function up(): void
    {
        DB::transaction(function () {
            $profesores = Profesor::query()
                ->get()
                ->keyBy(fn (Profesor $profesor) => $this->normalizar($profesor->nombre));

            $turnos = Turno::query()
                ->get()
                ->keyBy(fn (Turno $turno) => $this->normalizar($turno->nombre));

            $repetidos = [];

            foreach ($this->datos() as $fila) {
                [$numCurso, $codigo, $nombreCurso, $numAula, $turno, $inicio, $fin, $nombreProfesor] = $fila;

                $repetidos[$numCurso] = ($repetidos[$numCurso] ?? 0) + 1;

                $claveEdicion = $repetidos[$numCurso] > 1
                    ? $numCurso.'-'.$repetidos[$numCurso]
                    : $numCurso;

                $curso = Curso::query()->firstOrCreate(
                    ['cod_especialidad' => $codigo],
                    ['nombre_curso' => $nombreCurso],
                );

                $aula = Aula::query()->firstOrCreate(['num_aula' => $numAula]);

                $nombreTurno = $turno === 'M' ? 'Mañana' : 'Tarde';

                if (! $turnos->has($this->normalizar($nombreTurno))) {
                    $turnos->put(
                        $this->normalizar($nombreTurno),
                        Turno::query()->create([
                            'nombre' => $nombreTurno,
                            'h_inicio' => $turno === 'M' ? '09:00' : '16:00',
                            'h_fin' => $turno === 'M' ? '14:00' : '21:00',
                        ]),
                    );
                }

                $claveProfesor = $this->aliasProfesores()[$this->normalizar($nombreProfesor)]
                    ?? $this->normalizar($nombreProfesor);

                if (! $profesores->has($claveProfesor)) {
                    $claveProfesor = $this->resolverClaveProfesor($profesores, $nombreProfesor);
                }

                if (! $profesores->has($claveProfesor)) {
                    $profesores->put(
                        $claveProfesor,
                        Profesor::query()->create(['nombre' => $nombreProfesor]),
                    );
                }

                Edicion::query()->updateOrCreate(
                    ['num_curso' => $claveEdicion],
                    [
                        'curso_id' => $curso->id,
                        'profesor_id' => $profesores->get($claveProfesor)->id,
                        'aula_id' => $aula->id,
                        'turno_id' => $turnos->get($this->normalizar($nombreTurno))->id,
                        'f_inicio' => $inicio,
                        'f_final' => $fin,
                    ],
                );
            }
        });
    }

    public function down(): void
    {
        $claves = [];
        $repetidos = [];

        foreach ($this->datos() as $fila) {
            $numCurso = $fila[0];
            $repetidos[$numCurso] = ($repetidos[$numCurso] ?? 0) + 1;

            $claves[] = $repetidos[$numCurso] > 1
                ? $numCurso.'-'.$repetidos[$numCurso]
                : $numCurso;
        }

        Edicion::query()->whereIn('num_curso', $claves)->delete();
    }

    /**
     * Busca la clave de un profesor ya registrado tolerando variaciones en el
     * nombre (apellidos incompletos, erratas, etc.). Si no encuentra nada,
     * devuelve la clave del nombre recibido para crear uno nuevo.
     *
     * @param  Collection<string, Profesor>  $profesores
     */
    private function resolverClaveProfesor(Collection $profesores, string $nombre): string
    {
        $clave = $this->normalizar($nombre);

        if ($profesores->has($clave)) {
            return $clave;
        }

        foreach ($profesores as $claveExistente => $profesor) {
            if ($this->parecido($claveExistente, $clave)) {
                return $claveExistente;
            }
        }

        return $clave;
    }

    /**
     * Considera que dos nombres normalizados son la misma persona cuando se
     * parecen al menos en un 85 % (erratas del tipo Picu/Pricu o
     * Marín/Martín).
     */
    private function parecido(string $a, string $b): bool
    {
        $longitud = max(strlen($a), strlen($b));

        if ($longitud === 0) {
            return false;
        }

        return 1 - (levenshtein($a, $b) / $longitud) >= 0.85;
    }

    private function normalizar(?string $texto): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', mb_strtolower(Str::ascii((string) $texto))));
    }
};
