<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array|false $indicadores */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Maillot';

$cifras = [
    ['rotulo' => 'Ciclistas', 'valor' => $indicadores['ciclistas'] ?? null],
    ['rotulo' => 'Equipos', 'valor' => $indicadores['equipos'] ?? null],
    ['rotulo' => 'Etapas', 'valor' => $indicadores['etapas'] ?? null],
    ['rotulo' => 'Puertos', 'valor' => $indicadores['puertos'] ?? null],
    ['rotulo' => 'Kilómetros', 'valor' => $indicadores['kilometros'] ?? null],
];

$funciones = [
    [
        'titulo' => 'Buscador de ciclistas',
        'texto' => 'Filtra por nombre, edad y equipo, con ordenación y paginación.',
        'url' => ['/ciclista/index'],
    ],
    [
        'titulo' => 'Victorias por equipo',
        'texto' => 'Etapas ganadas por los ciclistas del equipo que elijas.',
        'url' => ['/equipo/victorias'],
    ],
    [
        'titulo' => 'Puertos por categoría',
        'texto' => 'Cuántos hay de cada categoría, su altura media y la pendiente máxima.',
        'url' => ['/puerto/estadisticas'],
    ],
];
?>
<div class="site-index">

    <div class="mb-4">
        <h1 class="display-5 fw-bold">La Vuelta, dato a dato</h1>
        <p class="lead mb-0">
            Consulta los equipos, ciclistas, etapas y puertos de la carrera.
        </p>
    </div>

    <?php if ($indicadores === false): ?>
        <div class="alert alert-warning" role="alert">
            No se han podido obtener los indicadores de la carrera.
        </div>
    <?php else: ?>
        <div class="row g-3 mb-5">
            <?php foreach ($cifras as $cifra): ?>
                <div class="col-6 col-md-4 col-lg">
                    <div class="indicador">
                        <div class="cifra"><?= $cifra['valor'] === null ? '-' : Html::encode(number_format((float) $cifra['valor'], 0, ',', '.')) ?></div>
                        <div class="rotulo"><?= Html::encode($cifra['rotulo']) ?></div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <h2 class="h4 mb-3">Qué puedes consultar</h2>

    <div class="row g-3">
        <?php foreach ($funciones as $funcion): ?>
            <div class="col-md-4">
                <div class="tarjeta-funcion d-flex flex-column">
                    <h3><?= Html::encode($funcion['titulo']) ?></h3>
                    <p class="text-body-secondary flex-grow-1"><?= Html::encode($funcion['texto']) ?></p>
                    <a class="btn btn-dark btn-sm align-self-start" href="<?= Url::to($funcion['url']) ?>">Ver</a>
                </div>
            </div>
        <?php endforeach ?>
    </div>

</div>
