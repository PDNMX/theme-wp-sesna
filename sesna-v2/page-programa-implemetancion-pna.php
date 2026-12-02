<?php
/**
 * Template Name: PNA - Implementación
 *
 * @package sesna
 */
get_header();

$ejes_data = [
    1 => [
        'color'       => '#6AC72C',
        'icono'       => 'Combatir.svg',
        'gradiente'   => 'linear-gradient(135deg, #F3FAF0 0%, #E8F5E3 100%)',
        'acento'      => '#225C0E',
        'titulo'      => 'Combatir la corrupción y la impunidad',
        'desc'        => 'Busca combatir la corrupción e impunidad mediante la generación, adecuación y fortalecimiento de los procesos de denuncia, detección, investigación, substanciación y sanción; promoviendo mecanismos de coordinación y transparencia proactiva.',
        'estrategias' => 15,
        'lineas'      => 35,
        'objetivos'   => [
            ['num'=>1,'texto'=>'Promover los mecanismos de coordinación de las autoridades competentes para la mejora de los procesos de prevención, denuncia, detección, investigación, substanciación y sanción de faltas administrativas y hechos de corrupción.'],
            ['num'=>2,'texto'=>'Fortalecer las capacidades institucionales para el desahogo de carpetas de investigación y causas penales en materia de delitos por hechos de corrupción.'],
        ],
    ],
    2 => [
        'color'       => '#1D70B8',
        'icono'       => 'Arbitrariedad.svg',
        'gradiente'   => 'linear-gradient(135deg, #F0F6FC 0%, #E1EFFC 100%)',
        'acento'      => '#0C365C',
        'titulo'      => 'Combatir la arbitrariedad y el abuso de poder',
        'desc'        => 'Busca disminuir los márgenes de arbitrariedad en el servicio público mediante mecanismos de profesionalización, integridad, control interno, auditoría, fiscalización, rendición de cuentas en el uso de recursos públicos y en la operación de procesos institucionales clave.',
        'estrategias' => 20,
        'lineas'      => 44,
        'objetivos'   => [
            ['num'=>3,'texto'=>'Fortalecer el servicio público mediante servicios profesionales de carrera y mecanismos de integridad a escala nacional, bajo principios de mérito, eficiencia, consistencia estructural, capacidad funcional, ética e integridad.'],
            ['num'=>4,'texto'=>'Fomentar el desarrollo y aplicación de procesos estandarizados de planeación presupuestación y ejercicio del gasto con un enfoque de máxima publicidad y participación de la sociedad en la gestión de riesgos y el fomento de la integridad empresarial.'],
            ['num'=>5,'texto'=>'Fortalecer los mecanismos de homologación de sistemas, principios, prácticas y capacidades de auditoría, fiscalización, control interno y rendición de cuentas a escala nacional.'],
        ],
    ],
    3 => [
        'color'       => '#74598F',
        'icono'       => 'Promover.svg',
        'gradiente'   => 'linear-gradient(135deg, #F7F2FA 0%, #EEE4F5 100%)',
        'acento'      => '#3A2649',
        'titulo'      => 'Promover la mejora de la gestión pública y de los puntos de contacto gobierno-sociedad',
        'desc'        => 'Busca fortalecer los puntos de contacto, espacios de interacción y esquemas de relación entre los entes públicos y distintos sectores de la sociedad, a fin de contener sus riesgos de corrupción.',
        'estrategias' => 16,
        'lineas'      => 36,
        'objetivos'   => [
            ['num'=>6,'texto'=>'Promover la implementación de esquemas que erradiquen áreas de riesgo que propician la corrupción en las interacciones que establecen ciudadanos y empresas con el gobierno al realizar trámites, y acceder a programas y servicios públicos.'],
            ['num'=>7,'texto'=>'Impulsar la adopción y homologación de reglas en materia de contrataciones públicas, asociaciones público-privadas y cabildeo, que garanticen interacciones íntegras e imparciales entre gobierno y sector privado.'],
        ],
    ],
    4 => [
        'color'       => '#E14586',
        'icono'       => 'Involucrar.svg',
        'gradiente'   => 'linear-gradient(135deg, #FCF0F4 0%, #F9DEE7 100%)',
        'acento'      => '#701D2D',
        'acento_lineas' => '#C13670',
        'titulo'      => 'Involucrar a la sociedad y el sector privado',
        'desc'        => 'Busca incentivar el involucramiento de diversos sectores de la sociedad en el control de la corrupción mediante el fortalecimiento e institucionalización de mecanismos de participación, vigilancia y autorregulación social, bajo un enfoque incluyente y con perspectiva de género.',
        'estrategias' => 13,
        'lineas'      => 25,
        'objetivos'   => [
            ['num'=>8,'texto'=>'Impulsar el desarrollo de mecanismos efectivos de participación que favorezcan el involucramiento social en el control de la corrupción, así como en la vigilancia y rendición de cuentas de las decisiones de gobierno.'],
            ['num'=>9,'texto'=>'Promover la adopción y aplicación de principios, políticas y programas de integridad y anticorrupción en el sector privado.'],
            ['num'=>10,'texto'=>'Fomentar la socialización y adopción de valores prácticos relevantes en la sociedad para el control de la corrupción.'],
        ],
    ],
];

$fichero_url_map = sesna_get_pna_fichero_map();
$fichero_anios   = array_keys($fichero_url_map);
sort($fichero_anios);
if (empty($fichero_anios)) {
    $fichero_anios = [(int) date('Y')];
}
?>

<div class="page-pna page-pna-implementacion front-page-bg">

    <!-- ── Breadcrumb ─────────────────────────────────────────── -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Política Nacional Anticorrupción', 'url' => home_url('/acciones-y-programas/politica-nacional-anticorrupcion/') ),
            array( 'label' => 'Implementación' ),
        ),
    ) ); ?>

    <!-- BLOQUE 1: Hero -->
    <section class="sesna-page-hero" aria-label="Encabezado de Implementación de la PNA">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-center">
                <div class="columna__12 columna__8--md columna__7--lg">
                    <h1 class="h1b patria color--pguinda600 mb--24">Implementación</h1>
                    <p class="sh1r mb--0 texto--justify">
                        En esta sección se presenta el Programa de Implementación de la Política Nacional Anticorrupción (PI-PNA), instrumento que traduce las prioridades de la PNA en estrategias, líneas de acción e indicadores para orientar su ejecución y seguimiento.
                    </p>
                </div>
                <div class="columna__12 columna__4--md columna__5--lg muestra--ninguno muestra--flex--md align-items-center justify-content-end">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ciclo_pna/implementacion.svg' ); ?>" alt="" class="sesna-hero__img" loading="eager">
                </div>
            </div>
        </div>
    </section>

    <!-- ── BLOQUE 2: PI-PNA ────────────────────────────────────── -->
    <section class="pt--24 pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--16">Programa de Implementación de la Política Nacional Anticorrupción</h2>

            <div class="pna-impl-panel pna-chart-card">
                <div class="reticulaGrid__12 align-items-stretch">

                    <!-- Izquierda: texto + botón -->
                    <div class="columna__12 columna__6--lg pna-impl-intro__text">
                        <div>
                            <p class="b1r mb--16 texto--justify">
                                El Programa de Implementación de la Política Nacional Anticorrupción (PI-PNA) es el instrumento técnico mediante el cual se operacionalizan las prioridades establecidas en la PNA, a través de estrategias líneas de acción.
                            </p>
                            <p class="b1r mb--16 texto--justify">
                                A través de estos elementos y de indicadores asociados a las estrategias, el PI-PNA articula la participación de las instituciones responsables de su implementación y permite dar seguimiento a los avances en el cumplimiento de los objetivos de la PNA.
                            </p>
                            <p class="b1r mb--0 texto--justify">
                                Su ejecución se concibe como un proceso coordinado, flexible y sujeto a mejora continua, en el que la información generada permite identificar avances y áreas de oportunidad para realizar, con base en evidencia, los ajustes necesarios a lo largo del proceso.
                            </p>
                        </div>

                        <div class="mt--24">
                            <button type="button" class="boton__primario boton--100sm boton--wrap"
                                    data-modal-target="#pdfViewerModal"
                                    data-pdf-url="<?php echo esc_url(sesna_get_media_attachment_url('PI-PNA_actualizacion-indicadores_2024-1.pdf','2024/03/PI-PNA_actualizacion-indicadores_2024-1.pdf')); ?>"
                                    data-pdf-title="PI-PNA – Actualización 2024"
                                    aria-label="Consultar PI-PNA Actualización 2024 en formato PDF">
                                <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20 flex-shrink-0') ?> Consultar PI-PNA (Actualización 2024)
                            </button>
                        </div>
                    </div>

                    <!-- Derecha: fecha + portada -->
                    <div class="columna__12 columna__6--lg pna-impl-intro__media">
                        <div class="pna-hero__badge mb--16">
                            <span class="pna-hero__badge-icon" aria-hidden="true">
                                <?= sesna_render_snd_svg_icon('snd-calendar', 'icono--20') ?>
                            </span>
                            <div>
                                <p class="sh1b color--neutro800 mb--0">Aprobado el 27 de enero de 2022</p>
                                <p class="b1r color--neutro600 mb--0">por el Comité Coordinador del Sistema Nacional Anticorrupción.</p>
                            </div>
                        </div>
                        <div class="pna-doc-cover pna-impl-intro__cover">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/home_v2/portada_pi.svg' ); ?>" alt="Portada Programa de Implementación de la PNA">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ── BLOQUE 3: Estructura ────────────────────────────────── -->
    <section class="pb--48">
        <div class="contenedor">

            <h2 class="h2b patria color--pguinda600 mb--16">Estructura del Programa de Implementación</h2>

            <!-- Card única: Fases + Donut -->
            <div class="pna-impl-panel pna-chart-card">

                <!-- 5 Fases – Chevron + portada -->
                <h3 class="sh1b color--neutro800 mb--16">
                    Proceso de integración del Programa de Implementación
                </h3>
                <?php
                $fases = [
                    'Planeación',
                    'Primera ronda de mesas de trabajo',
                    'Borrador del Programa de Implementación',
                    'Segunda ronda de mesas de trabajo',
                    'Integración y aprobación del PI-PNA por parte del CC-SNA',
                ];
                ?>
                <div class="pna-fases-layout">

                    <!-- Flechas -->
                    <div class="pna-fases-track">
                        <?php foreach ($fases as $i => $titulo) : ?>
                        <div class="pna-fase-step<?php echo $i === 0 ? ' pna-fase-step--first' : ''; ?>">
                            <span class="sdsb pna-fase-step__num">Fase <?php echo $i + 1; ?>:</span>
                            <span class="sdr pna-fase-step__title mb--0"><?php echo esc_html($titulo); ?></span>
                        </div>
                        <?php endforeach; ?>
                        <!-- Flecha gris de cierre (escritorio) -->
                        <div class="pna-fase-end" aria-hidden="true"></div>
                    </div>

                    <!-- Portada -->
                    <div class="pna-fases-cover">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/img/home_v2/pna_portada.png' ); ?>"
                             alt="Portada PI-PNA">
                    </div>

                </div>

                <hr class="divisor my--24" />

                <!-- Donut 4 ejes (mismo diseño que Diseño PNA: pna-wheel) -->
                <div class="reticulaGrid__12 align-items-center justify-content-center my--24 posicion--relativa">

                    <!-- Izquierda: Eje 1 y 3 -->
                    <div class="columna__12 columna__6--md columna__4--lg pna-eje-col pna-eje-col--left">
                        <?php foreach ([1,3] as $n) :
                            $e = $ejes_data[$n];
                        ?>
                        <div class="posicion--relativa ancho--100">
                            <div class="pna-eje-btn pna-eje-btn--<?php echo $n; ?><?php echo $n === 1 ? ' active' : ''; ?>" data-eje="<?php echo $n; ?>" role="button" tabindex="0" aria-pressed="<?php echo $n === 1 ? 'true' : 'false'; ?>">
                                <div class="muestra--flex align-items-center gap--16">
                                    <div class="pna-eje-btn__badge" aria-hidden="true">
                                        <span class="pna-eje-btn__badge-label">Eje</span>
                                        <span class="pna-eje-btn__badge-num"><?php echo $n; ?></span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="pna-eje-btn__title"><?php echo esc_html($e['titulo']); ?></p>
                                        <div class="pna-eje-btn__bar" aria-hidden="true"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pna-connector pna-connector--right pna-connector--<?php echo $n; ?> muestra--ninguno muestra--flex--lg align-items-center" aria-hidden="true">
                                <span class="pna-connector__line"></span>
                                <span class="pna-connector__dot"></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Centro: Rueda Donut SVG -->
                    <div class="columna__12 columna__4--lg muestra--flex flex-direction-column align-items-center justify-content-center pna-eje-col--wheel">
                        <div class="pna-wheel-container muestra--flex flex-direction-column align-items-center justify-content-center ancho--100">
                            <div class="pna-wheel pna-wheel-wrap">
                                <svg class="pna-wheel-svg" viewBox="0 0 320 320">
                                    <!-- Eje 1: superior izquierdo -->
                                    <g class="pna-wheel-slice active" data-eje="1" role="button" tabindex="0" aria-pressed="true" aria-label="Eje 1: <?php echo esc_attr($ejes_data[1]['titulo']); ?>">
                                        <path d="M 160 160 L 20 160 A 140 140 0 0 1 160 20 Z" fill="<?php echo $ejes_data[1]['color']; ?>" stroke="#ffffff" stroke-width="6" stroke-linejoin="round" />
                                        <foreignObject x="56" y="56" width="58" height="58" style="pointer-events: none;">
                                            <div xmlns="http://www.w3.org/1999/xhtml" class="pna-wheel-icon-wrap">
                                                <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ejes_objetivos/' . $ejes_data[1]['icono'] ); ?>" width="50" height="50" alt="" class="pna-wheel-icon">
                                            </div>
                                        </foreignObject>
                                    </g>
                                    <!-- Eje 2: superior derecho -->
                                    <g class="pna-wheel-slice" data-eje="2" role="button" tabindex="0" aria-pressed="false" aria-label="Eje 2: <?php echo esc_attr($ejes_data[2]['titulo']); ?>">
                                        <path d="M 160 160 L 160 20 A 140 140 0 0 1 300 160 Z" fill="<?php echo $ejes_data[2]['color']; ?>" stroke="#ffffff" stroke-width="6" stroke-linejoin="round" />
                                        <foreignObject x="208" y="56" width="58" height="58" style="pointer-events: none;">
                                            <div xmlns="http://www.w3.org/1999/xhtml" class="pna-wheel-icon-wrap">
                                                <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ejes_objetivos/' . $ejes_data[2]['icono'] ); ?>" width="50" height="50" alt="" class="pna-wheel-icon">
                                            </div>
                                        </foreignObject>
                                    </g>
                                    <!-- Eje 4: inferior derecho -->
                                    <g class="pna-wheel-slice" data-eje="4" role="button" tabindex="0" aria-pressed="false" aria-label="Eje 4: <?php echo esc_attr($ejes_data[4]['titulo']); ?>">
                                        <path d="M 160 160 L 300 160 A 140 140 0 0 1 160 300 Z" fill="<?php echo $ejes_data[4]['color']; ?>" stroke="#ffffff" stroke-width="6" stroke-linejoin="round" />
                                        <foreignObject x="208" y="208" width="58" height="58" style="pointer-events: none;">
                                            <div xmlns="http://www.w3.org/1999/xhtml" class="pna-wheel-icon-wrap">
                                                <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ejes_objetivos/' . $ejes_data[4]['icono'] ); ?>" width="50" height="50" alt="" class="pna-wheel-icon">
                                            </div>
                                        </foreignObject>
                                    </g>
                                    <!-- Eje 3: inferior izquierdo -->
                                    <g class="pna-wheel-slice" data-eje="3" role="button" tabindex="0" aria-pressed="false" aria-label="Eje 3: <?php echo esc_attr($ejes_data[3]['titulo']); ?>">
                                        <path d="M 160 160 L 160 300 A 140 140 0 0 1 20 160 Z" fill="<?php echo $ejes_data[3]['color']; ?>" stroke="#ffffff" stroke-width="6" stroke-linejoin="round" />
                                        <foreignObject x="56" y="208" width="58" height="58" style="pointer-events: none;">
                                            <div xmlns="http://www.w3.org/1999/xhtml" class="pna-wheel-icon-wrap">
                                                <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ejes_objetivos/' . $ejes_data[3]['icono'] ); ?>" width="50" height="50" alt="" class="pna-wheel-icon">
                                            </div>
                                        </foreignObject>
                                    </g>
                                    <!-- Círculo interior para efecto Donut -->
                                    <circle cx="160" cy="160" r="78" fill="#ffffff" />
                                </svg>

                                <!-- Centro: Objetivo de la PNA -->
                                <div class="pna-wheel-center">
                                    <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ejes_objetivos/problema.svg' ); ?>" width="38" height="38" alt="" class="pna-wheel-center__img">
                                    <strong class="pna-wheel-center__label color--pguinda600">Problema:</strong>
                                    <span class="pna-wheel-center__text color--neutro800">"Incapacidad para controlar la corrupción, esto es, prevenirla, detectarla y sancionarla eficazmente".</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Derecha: Eje 2 y 4 -->
                    <div class="columna__12 columna__6--md columna__4--lg pna-eje-col pna-eje-col--right">
                        <?php foreach ([2,4] as $n) :
                            $e = $ejes_data[$n];
                        ?>
                        <div class="posicion--relativa ancho--100">
                            <div class="pna-eje-btn pna-eje-btn--<?php echo $n; ?>" data-eje="<?php echo $n; ?>" role="button" tabindex="0" aria-pressed="false">
                                <div class="muestra--flex align-items-center gap--16">
                                    <div class="pna-eje-btn__badge" aria-hidden="true">
                                        <span class="pna-eje-btn__badge-label">Eje</span>
                                        <span class="pna-eje-btn__badge-num"><?php echo $n; ?></span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="pna-eje-btn__title"><?php echo esc_html($e['titulo']); ?></p>
                                        <div class="pna-eje-btn__bar" aria-hidden="true"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pna-connector pna-connector--left pna-connector--<?php echo $n; ?> muestra--ninguno muestra--flex--lg align-items-center" aria-hidden="true">
                                <span class="pna-connector__line"></span>
                                <span class="pna-connector__dot"></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>

                <!-- Pie de sección: Mensaje informativo SND v1.0.0 (Informativo) -->
                <div id="pna-impl-eje-hint" class="mensajeInformativo mensajeInformativo--informativo mt--8 mb--24" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="pna-impl-eje-hint">
                    Selecciona un eje para conocer sus objetivos específicos, número de estrategias y líneas de acción.
                </div>

                <hr class="divisor my--24" />

                <!-- Paneles de eje -->
                <div class="pna-objectives-panel muestra--flex flex-direction-column ancho--100" id="objectivesPanelImplementacion">
                    <?php foreach ($ejes_data as $n => $e) : ?>
                    <div class="pna-eje-content pna-eje-content--<?php echo $n; ?><?php echo $n === 1 ? ' active' : ' muestra--ninguno'; ?>" id="content-eje-<?php echo $n; ?>">
                        <div class="reticulaGrid__12 align-items-start">

                            <!-- Columna Izquierda: Viñeta, Título, Descripción y cifras -->
                            <div class="columna__12 columna__5--lg pna-eje-content__left">
                                <div class="pna-eje-content__pill">Eje <?php echo $n; ?></div>
                                <h3 class="sh0b mb--16 pna-eje-content__heading"><?php echo esc_html($e['titulo']); ?></h3>
                                <p class="b1r mb--16 texto--justify">
                                    <?php echo esc_html($e['desc']); ?>
                                </p>
                                <div class="pna-eje-metrics">
                                    <div class="pna-eje-metric">
                                        <div class="pna-eje-metric__num"><?php echo $e['estrategias']; ?></div>
                                        <div class="sdr pna-eje-metric__label mb--0">Estrategias</div>
                                    </div>
                                    <div class="pna-eje-metric pna-eje-metric--secondary">
                                        <div class="pna-eje-metric__num"><?php echo $e['lineas']; ?></div>
                                        <div class="sdr pna-eje-metric__label mb--0">Líneas de<br>Acción</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Columna Derecha: Objetivos específicos asociados -->
                            <div class="columna__12 columna__7--lg pna-eje-content__right">
                                <div class="pna-eje-content__subheader">
                                    <h4 class="b1sb mb--0 pna-eje-content__subheading">Objetivos específicos asociados</h4>
                                </div>
                                <div class="muestra--flex flex-direction-column">
                                    <?php foreach ($e['objetivos'] as $obj) : ?>
                                    <div class="pna-eje-obj-row">
                                        <span class="pna-eje-obj-num"><?php echo $obj['num']; ?></span>
                                        <span class="b1r texto--justify"><?php echo esc_html($obj['texto']); ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ── BLOQUE 4: Documentos e informes ────────────────────── -->
    <section class="pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--16">Documentos e informes del PI-PNA</h2>
            <?php
            $docs_cols = [
                ['icono'=>'Programas.svg','titulo'=>'Programa','desc'=>'Versiones del Programa de Implementación de la PNA.','docs'=>[
                    ['label'=>'PI-PNA aprobado 2022','nota'=>'Versión original aprobada por el CC-SNA','file'=>'Programa_Implementacion_PNA_.pdf','path'=>'2024/04/Programa_Implementacion_PNA_.pdf'],
                    ['label'=>'Actualización 2024','nota'=>'Actualización de indicadores','file'=>'PI-PNA_actualizacion-indicadores_2024-1.pdf','path'=>'2024/03/PI-PNA_actualizacion-indicadores_2024-1.pdf'],
                    ['label'=>'Criterios de Ejecución','nota'=>'Criterios de Ejecución y Seguimiento del PI-PNA','file'=>'Cirterios-Ejecucion-y-Seguimiento-PI-PNA_151223.pdf','path'=>'2023/12/Cirterios-Ejecucion-y-Seguimiento-PI-PNA_151223.pdf'],
                ]],
                ['icono'=>'Informes.svg','titulo'=>'Informes','desc'=>'Seguimiento a la ejecución del PI-PNA por periodo.','docs'=>[
                    ['label'=>'Primer Informe','nota'=>'Resultados al 28 de abril de 2023','file'=>'Primer-Informe-de-ejecucion-del-PI-PNA-28.04.2023.pdf','path'=>'2023/04/Primer-Informe-de-ejecucion-del-PI-PNA-28.04.2023.pdf'],
                    ['label'=>'Segundo Informe','nota'=>'Resultados mayo 2024','file'=>'SEGUNDO-INFORME-PI-PNA.pdf','path'=>'2024/05/SEGUNDO-INFORME-PI-PNA.pdf'],
                ]],
                ['icono'=>'Anexos.svg','titulo'=>'Anexos','desc'=>'Material complementario de los informes de seguimiento.','docs'=>[
                    ['label'=>'Anexo Segundo Informe','nota'=>'Datos estadísticos detallados','file'=>'ANEXO_INFORME_PI-PNA.pdf','path'=>'2024/05/ANEXO_INFORME_PI-PNA.pdf'],
                ]],
            ];
            ?>
            <div class="reticulaGrid__12">
                <?php foreach ($docs_cols as $col) : ?>
                <div class="columna__12 columna__6--md columna__4--lg pna-chart-card">
                    <div class="pna-doc-card-compact pna-impl-doc-card">
                        <!-- Header -->
                        <div class="pna-impl-doc-header">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/implementacion_pna/' . $col['icono'] ); ?>"
                                 alt=""
                                 width="75"
                                 height="75"
                                 class="pna-impl-doc-icon">
                            <h3 class="pna-impl-doc-title sh1b mb--0"><?php echo esc_html($col['titulo']); ?></h3>
                        </div>
                        <!-- Documentos -->
                        <div class="muestra--flex flex-direction-column gap--4 flex-grow-1">
                            <?php foreach ($col['docs'] as $doc) :
                                $url = sesna_get_media_attachment_url($doc['file'], $doc['path']);
                            ?>
                                <?php if ($url) : ?>
                                <a href="#"
                                   data-modal-target="#pdfViewerModal"
                                   data-pdf-url="<?php echo esc_url($url); ?>"
                                   data-pdf-title="<?php echo esc_attr($doc['label']); ?>"
                                   class="pna-impl-doc-link pna-doc-item">
                                    <span class="pna-impl-doc-link__text">
                                        <span class="b1sb color--neutro800 dblock mb--4"><?php echo esc_html($doc['label']); ?></span>
                                        <span class="sdr color--neutro600 mb--0"><?php echo esc_html($doc['nota']); ?></span>
                                    </span>
                                    <span class="muestra--flex align-items-center gap--4 flex-shrink-0">
                                        <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20 color--pguinda600') ?>
                                        <span class="sh1b color--pguinda600 mb--0">PDF</span>
                                    </span>
                                </a>
                                <?php else : ?>
                                <span class="pna-impl-doc-disabled">
                                    <span class="pna-impl-doc-link__text">
                                        <span class="b1sb color--neutro500 dblock mb--4"><?php echo esc_html($doc['label']); ?></span>
                                        <span class="sdr color--neutro500 mb--0"><?php echo esc_html($doc['nota']); ?></span>
                                    </span>
                                    <span class="muestra--flex align-items-center gap--4 flex-shrink-0">
                                        <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20 color--neutro500') ?>
                                        <span class="sh1b color--neutro500 mb--0">PDF</span>
                                    </span>
                                </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ── BLOQUE 5: Fichero ──────────────────────────────────── -->
    <section class="pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--16">Fichero del Informe PI-PNA</h2>
            <p class="sh1r color--neutro600 mb--24">
                Consulta las fichas de análisis que integran el Informe del Programa de Implementación de la PNA por año y por eje temático.
            </p>

            <?php
            // Lista plana de fichas (año + eje) a partir de $fichero_url_map
            $fichero_list = [];
            foreach ($fichero_url_map as $f_anio => $f_ejes) {
                foreach ($f_ejes as $f_eje => $f_url) {
                    if (empty($f_url) || empty($ejes_data[$f_eje])) continue;
                    $fichero_list[] = [
                        'anio'   => $f_anio,
                        'eje'    => $f_eje,
                        'titulo' => 'Ficha de análisis — Eje ' . $f_eje,
                        'tipo'   => $ejes_data[$f_eje]['titulo'],
                        'url'    => $f_url,
                    ];
                }
            }
            usort($fichero_list, function($a, $b) {
                return $b['anio'] <=> $a['anio'] ?: $a['eje'] <=> $b['eje'];
            });
            ?>

            <div class="tx-comite-panel pna-chart-card">

                <!-- Encabezado y contador -->
                <div class="tx-comite-panel__header mb--24">
                    <div>
                        <p class="b1r color--neutro600 mb--0" id="fichero-count-status" aria-live="polite">
                            Mostrando <?php echo count($fichero_list); ?> de <?php echo count($fichero_list); ?> fichas
                        </p>
                    </div>
                    <button type="button" id="fichero-btn-reset" class="boton__fantasma tx-comite-reset-btn muestra--ninguno">
                        <?= sesna_render_snd_svg_icon('snd-close', 'icono--20') ?>
                        Limpiar filtros
                    </button>
                </div>

                <!-- Filtros -->
                <div class="reticulaGrid__12 mb--32 align-items-end">
                    <div class="columna__12 columna__6--md columna__3--lg">
                        <label for="fichero-filter-anio" class="b1sb dblock color--neutro800 mb--8">Año</label>
                        <div class="tx-select-wrap">
                            <select id="fichero-filter-anio" class="tx-comite-select tx-comite-filter-control">
                                <option value="Todos">Todos</option>
                                <?php foreach ($fichero_anios as $anio) : ?>
                                <option value="<?php echo esc_attr($anio); ?>"><?php echo esc_html($anio); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= sesna_render_snd_svg_icon('snd-chevron--down', 'icono--20 tx-select-chevron') ?>
                        </div>
                    </div>
                    <div class="columna__12 columna__6--md columna__3--lg">
                        <label for="fichero-filter-eje" class="b1sb dblock color--neutro800 mb--8">Eje</label>
                        <div class="tx-select-wrap">
                            <select id="fichero-filter-eje" class="tx-comite-select tx-comite-filter-control">
                                <option value="Todos">Todos</option>
                                <?php foreach ([1,2,3,4] as $en) : ?>
                                <option value="<?php echo $en; ?>">Eje <?php echo $en; ?>: <?php echo esc_html($ejes_data[$en]['titulo']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= sesna_render_snd_svg_icon('snd-chevron--down', 'icono--20 tx-select-chevron') ?>
                        </div>
                    </div>
                </div>

                <!-- Lista de fichas -->
                <div class="tx-comite-card-list" id="fichero-list-container">
                    <?php foreach ($fichero_list as $f) : ?>
                    <div class="tx-comite-card fichero-card" data-anio="<?php echo esc_attr($f['anio']); ?>" data-eje="<?php echo esc_attr($f['eje']); ?>">
                        <div class="tx-comite-card-date">
                            <div class="sh0b color--neutro600 mb--0 tx-comite-card-year"><?php echo esc_html($f['anio']); ?></div>
                        </div>
                        <div class="tx-comite-card-info">
                            <h3 class="sh1b color--neutro800 mb--8 tx-comite-card-title"><?php echo esc_html($f['titulo']); ?></h3>
                            <p class="b1r color--neutro700 mb--0 tx-comite-card-subtitle"><span class="b1sb color--neutro800">Eje <?php echo esc_html($f['eje']); ?>:</span> <?php echo esc_html($f['tipo']); ?></p>
                        </div>
                        <div class="tx-comite-card-action">
                            <button type="button" class="boton__fantasma" data-modal-target="#pdfViewerModal" data-pdf-url="<?php echo esc_url($f['url']); ?>" data-pdf-title="<?php echo esc_attr($f['titulo'] . ' (' . $f['anio'] . ')'); ?>" aria-label="<?php echo esc_attr('Consultar ' . $f['titulo'] . ' (' . $f['anio'] . ')'); ?>">
                                <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20') ?>
                                Consultar
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Estado vacío — Mensajes informativos SND v1.0.0 (Informativo) -->
                <div role="status">
                    <div id="fichero-empty-state" class="mensajeInformativo mensajeInformativo--informativo mt--16<?php echo empty($fichero_list) ? '' : ' muestra--ninguno'; ?>" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="fichero-empty-state">
                        No se encontraron fichas que coincidan con los filtros seleccionados.
                    </div>
                </div>

            </div><!-- fin tx-comite-panel -->
        </div>
    </section>

</div><!-- .page-pna-implementacion -->

<?php get_template_part('template-parts/visor-pdf'); ?>

<?php get_footer(); ?>
