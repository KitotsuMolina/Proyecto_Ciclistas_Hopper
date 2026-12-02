<?php

declare(strict_types=1);

namespace app\controllers;

use yii\web\Controller;

/**
 * F03 - Buscador de ciclistas (Active Record).
 * F04 - Ficha de ciclista con su informacion relacionada (Active Record).
 *
 * PENDIENTE DE IMPLEMENTAR.
 */
class CiclistaController extends Controller
{
    /**
     * F03. Buscador de ciclistas por nombre, edad y equipo.
     * Mecanismo: Active Record. Debe incluir ordenación y paginación.
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * F04. Ficha de un ciclista: equipo, etapas ganadas, puertos coronados
     * y maillots llevados (relación N:M a través de la tabla lleva).
     * Mecanismo: Active Record.
     */
    public function actionView(int $dorsal): string
    {
        return $this->render('view', ['dorsal' => $dorsal]);
    }
}
