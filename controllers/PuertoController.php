<?php

declare(strict_types=1);

namespace app\controllers;

use yii\web\Controller;

/**
 * F02 - Estadísticas de puertos por categoría (DAO).
 *
 * PENDIENTE DE IMPLEMENTAR.
 */
class PuertoController extends Controller
{
    /**
     * F02. Número de puertos, altura media y pendiente máxima por categoría.
     * Mecanismo: DAO. Agregación (COUNT, AVG, MAX) y agrupación.
     */
    public function actionEstadisticas(): string
    {
        return $this->render('estadisticas');
    }
}
