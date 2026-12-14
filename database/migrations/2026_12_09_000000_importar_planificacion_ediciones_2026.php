<?php

use App\Models\Aula;
use App\Models\Curso;
use App\Models\Edicion;
use App\Models\Profesor;
use App\Models\Turno;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Importa la planificación de ediciones 2026 facilitada por el centro.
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
            ['25/2357', 'IFCT56', 'EXCEL AVANZADO Y POWER BI', '10', 'T', '2026-05-21', '2026-07-01', 'Enrique Martínez García'],
            ['25/2356', 'IFCM0110', 'OPERACIÓN EN SISTEMAS DE COMUNICACIÓN DE VOZ Y DATOS', '13', 'T', '2026-05-27', '2026-10-22', 'Raúl Martínez Lara'],
            ['25/2322', 'ADGG0208', 'OFIMATICA (MF0233_2:Ofimática)', '8', 'M', '2026-06-03', '2026-07-23', 'Miguel Ángel Sierra Pérez'],
            ['25/2356', 'IFCT56', 'EXCEL AVANZADO Y POWER BI', '8', 'M', '2026-06-04', '2026-07-15', 'Sergio Andrés Celmin'],
            ['25/2325', 'IFCT0310', 'ADMINISTRACIÓN DE BASES DE DATOS', '13', 'M', '2026-06-05', '2026-12-02', 'Alberto Arranz Ramos'],
            ['25/2401', 'IFCT142', 'PROCEDIMIENTOS BÁSICOS EN IMPRESIÓN Y DISEÑO 3D', '4', 'T', '2026-06-05', '2026-07-03', 'Pablo Pastor'],
            ['25/2383', 'IFCD65EXP', 'JAVASCRIPT AVANZADO E IONIC', '11', 'M', '2026-06-22', '2026-07-31', 'Carmelo Escribano'],
            ['25/2332', 'IFCD0110', 'CONFECCIÓN Y PUBLICACIÓN DE PÁGINAS WEB', '6', 'M', '2026-07-06', '2026-12-03', 'Alejandro Lanas Moreno'],
            ['25/2416', 'IFCT0109', 'SEGURIDAD INFORMÁTICA', '10', 'T', '2026-07-08', '2026-10-23', 'Juan Luis Romero Pozo'],
            ['25/2402', 'IFCT0108', 'OPERACIONES AUXILIARES DE MONTAJE Y MANTENIMIENTO DE SISTEMAS MICROINFORMÁTICOS', '7', 'T', '2026-07-08', '2026-10-23', 'Juan Carlos Cuevas'],
            ['25/2403', 'IFCD0112', 'PROGRAMACIÓN CON LENGUAJES ORIENTADOS A OBJETOS Y BASES DE DATOS RELACIONALES', '14', 'T', '2026-07-10', '2027-02-02', 'Alberto Yagüe López'],
            ['25/2407', 'IFCT57', 'REPARACIÓN DE SMARTPHONES Y DISPOSITIVOS MÓVILES', '16', 'M', '2026-09-02', '2026-10-05', 'Jorge Aragón Páez'],
            ['25/2438', 'IFCT0073', 'MEJORA TU PRODUCTIVIDAD CON INTELIGENCIA ARTIFICIAL*', '3', 'M', '2026-09-04', '2026-10-06', 'Miguel Ángel Romero Pasamontes'],
            ['25/2345', 'IFCD0011', 'DESARROLLO Y VISUALIZACIÓN DE DATOS CON PYTHON', '15', 'T', '2026-09-04', '2026-10-16', 'Francisco de Borja Plana Muñoz'],
            ['25/2351', 'IFCD41', 'ESCULTURA DIGITAL CON ZBRUSH', '4', 'T', '2026-09-04', '2026-10-18', 'Raquel Martínez Díaz'],
            ['25/2431', 'IFCD0016', 'CREACIÓN DE VIDEOJUEGOS CON UNREAL ENGINE', '9', 'T', '2026-09-04', '2026-12-22', 'Salvador Martín Sánchez'],
            ['25/2398', 'IFCT142', 'PROCEDIMIENTOS BÁSICOS EN IMPRESIÓN Y DISEÑO 3D', '4', 'M', '2026-03-08', '2026-10-13', 'Pablo Pastor'],
            ['25/2373', 'SSCE04', 'INGLES B2', '8', 'M', '2026-09-03', '2026-12-18', 'Pilar González Aragón'],
            ['25/2420', 'IFCT0108', 'OPERACIONES AUXILIARES DE MONTAJE Y MANTENIMIENTO DE SISTEMAS MICROINFORMÁTICOS', '7', 'M', '2026-09-03', '2026-12-04', 'Daniel del Pozo'],
            ['25/2309', 'IFCT0309', 'MONTAJE Y REPARACIÓN DE SISTEMAS MICROINFORMÁTICOS', '16', 'T', '2026-09-10', '2027-01-21', 'Silvia Menéndez'],
            ['25/2405', 'IFCD0112', 'PROGRAMACIÓN CON LENGUAJES ORIENTADOS A OBJETOS Y BASES DE DATOS RELACIONALES', '14', 'T', '2026-09-14', '2027-03-03', 'Alfonso Javier Gil'],
            ['25/2341', 'IFCD28', 'DESARROLLO DE VIDEOJUEGOS Y REALIDAD VIRTUAL CON UNITY 3D', '9', 'M', '2026-10-02', '2026-12-22', 'Alejandro Vélez'],
            ['25/2372', 'SSCE04', 'INGLES B2', '8', 'T', '2026-10-08', '2026-12-18', 'Alina Pricu'],
            ['25/2363', 'IFCT0409', 'IMPLANTACIÓN Y GESTIÓN DE ELEMENTOS INFORMÁTICOS - SISTEMAS DOMÓTICOS E INMÓTICOS', '16', 'M', '2026-10-03', '2027-02-25', 'Alejandro Soto'],
            ['25/2408', 'IFCT0015', 'PROGRAMACIÓN DE ARDUINO Y PLACAS ROBÓTICAS AVANZADAS', '3', 'T', '2026-10-13', '2026-11-25', 'Francisco Rafael Sánchez Escalado'],
            ['25/2324', 'IFCT0310', 'ADMINISTRACIÓN DE BASES DE DATOS', '15', 'T', '2026-10-22', '2027-03-08', 'Jorge Martín Morales'],
            ['25/2417', 'IFCT0109', 'SEGURIDAD INFORMÁTICA', '10', 'M', '2026-10-26', '2027-02-25', 'Edwin Samaniego'],
            ['25/2397', 'IFCM0110', 'OPERACIÓN EN SISTEMAS DE COMUNICACIÓN DE VOZ Y DATOS', '13', 'T', '2026-10-26', '2027-03-19', 'Eduardo Fernández'],
            ['25/2384', 'IFCD65EXP', 'JAVASCRIPT AVANZADO E IONIC', '11', 'T', '2026-11-03', '2026-12-14', 'Roberto Honera'],
            ['25/2423', 'ELEQ0111', 'OPERACIONES AUXILIARES DE MONTAJE Y MANTENIMIENTO DE EQUIPOS ELÉCTRICOS Y ELECTRÓNICOS *', '7', 'T', '2026-11-03', '2027-02-16', 'Diego Alejandro Yepes'],
            ['25/2439', 'IFCT0073', 'MEJORA TU PRODUCTIVIDAD CON INTELIGENCIA ARTIFICIAL*', '14', 'M', '2026-11-18', '2026-12-18', 'Miguel Ángel Romero Pasamontes'],
        ];
    }

    /**
     * Algunos profesores ya existen en la base de datos con el nombre
     * abreviado o escrito de otra forma. Se enlazan con su registro real
     * para no duplicarlos.
     */
    /** @return array<string, string> */
    private function aliasProfesores(): array
    {
        return [
            'enrique martinez garcia' => 'enrique martinez',
            'sergio andres celmin' => 'sergio andres',
            'salvador martin sanchez' => 'salvador marin',
            'alina pricu' => 'alina picu',
            'edwin samaniego' => 'edwin samame',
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

    private function normalizar(?string $texto): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', mb_strtolower(Str::ascii((string) $texto))));
    }
};
