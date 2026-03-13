<?php

use yii\helpers\Html;
use app\models\Tables;

/** @var yii\web\View $this */
/** @var app\models\Application $model */

$this->title = 'Создать заявку';
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="application-create">

    <h3><?= Html::encode($this->title) ?></h3>

    <?= $this->render('_form', [
        'model' => $model,
        'table' => $table,
    ]) ?>

</div>
