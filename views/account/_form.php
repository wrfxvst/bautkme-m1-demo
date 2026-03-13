<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Application $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="application-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="w-50">
        <?= $form->field($model, 'date_start')->textInput(['type' => 'datetime-local']) ?>
    </div>

    <div class="w-50">
        <?= $form->field($model, 'tables_id')->dropDownList($table, ['prompt' => 'Выберите столик']) ?>
    </div>

    <div class="w-50">
        <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Отправить', ['class' => 'btn btn-outline-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
