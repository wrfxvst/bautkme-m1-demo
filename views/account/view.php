<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Application $model */

$this->title = "Заявка: №" . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = "Заявка: №" . $model->id . " от " . Yii::$app->formatter->asDatetime($model->created_at, 'php:d.m.Y H:i:s');
\yii\web\YiiAsset::register($this);
?>
<div class="application-view">

    <h3><?= "Заявка: №" . $model->id . " от " . Yii::$app->formatter->asDatetime($model->created_at, 'php:d.m.Y H:i:s'); ?></h3>

    <p>
        <?= Html::a('Назад', 'index', ['class' => 'btn btn-outline-primary'])?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
        'id',
        [
            'attribute' => 'created_at',
            'value' => Yii::$app->formatter->asDatetime($model->created_at, 'php:d.m.Y H:i:s'),
        ],
        [
            'attribute' => 'date_start',
            'value' => Yii::$app->formatter->asDate($model->date_start, 'php:d.m.Y'),
        ],
        [
            'attribute' => 'tables_id',
            'label' => 'Столик',
            'value' => $model->tables->title,
        ],
        [
            'attribute' => 'status_id',
            'value' => $model->status->title,
        ],
        ],
    ]) ?>

</div>
