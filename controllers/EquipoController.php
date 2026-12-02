<?php

declare(strict_types=1);

namespace app\controllers;

use yii\web\Controller;

/**
 * F01 - Etapas ganadas por los ciclistas de un equipo (DAO).
 *
 * PENDIENTE DE IMPLEMENTAR.
 */
class EquipoController extends Controller
{
    /**
     * F01. El usuario elige un equipo y se muestran sus ciclistas con el
     * número de etapas ganadas, solo los que tengan alguna victoria.
     * Mecanismo: DAO. Proyección, selección parametrizada, reunión,
     * agrupación, COUNT y ordenación descendente.
     */
    public function actionVictorias(): string
    {
        return $this->render('victorias');
    }
}
