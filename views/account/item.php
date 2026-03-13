<?php
use yii\helpers\Html;
?>

<div class="card mb-3">
  <div class="card-header fw-bold fs-5">
    Заявка № <?= $model->id ?> от <?= Yii::$app->formatter->asDatetime($model->created_at, 'php:d.m.Y H.i.s') ?>
  </div>
  <div class="card-body">
    <div class="py-1">
        <span class="fw-bold">Дата бронирования: </span><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:d.m.Y H.i.s') ?>
    </div>

    <div class="border-top py-1">
        <span class="fw-bold">Столик: </span><?= $model->tables->title ?> 
    </div>

    <div class="border-top py-1">
        <span class="fw-bold">Количество гостей: </span><?= $model->tables->quantity ?> 
    </div>

    <div class="border-top py-1">
        <span class="fw-bold">Статус: </span><?= $model->status->title ?> 
    </div>

    <div class='d-flex gap-3 m-2'>
        <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-outline-primary']) ?>
        <?= $model->status->alias === 'success' && !$model?->feedback
        ? Html::a('Отзыв', ['feedback', 'id' => $model->id], ['class' => 'btn btn-outline-warning'])
        : ''
        ?>
    </div>
</div>