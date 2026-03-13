<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "application".
 *
 * @property int $id
 * @property string $date_start
 * @property int $user_id
 * @property int $tables_id
 * @property int $status_id
 * @property string $phone
 * @property string $created_at
 *
 * @property Feedback $feedback
 * @property Status $status
 * @property Tables $tables
 * @property User $user
 */
class Application extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'application';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_start', 'user_id', 'tables_id', 'status_id', 'phone'], 'required'],
            [['date_start', 'created_at'], 'safe'],
            [['user_id', 'tables_id', 'status_id'], 'integer'],
            [['phone'], 'string', 'max' => 255],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => Status::class, 'targetAttribute' => ['status_id' => 'id']],
            [['tables_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tables::class, 'targetAttribute' => ['tables_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Номер',
            'date_start' => 'Дата начала',
            'user_id' => 'Номер пользователя',
            'tables_id' => 'Номер столика',
            'status_id' => 'Номер статуса',
            'phone' => 'Телефон',
            'created_at' => 'Создано',
        ];
    }

    /**
     * Gets query for [[Feedback]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeedback()
    {
        return $this->hasOne(Feedback::class, ['application_id' => 'id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(Status::class, ['id' => 'status_id']);
    }

    /**
     * Gets query for [[Tables]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTables()
    {
        return $this->hasOne(Tables::class, ['id' => 'tables_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function beforeValidate()
    {
        if (parent::beforeValidate()) {
            // Преобразуем из формата "Y-m-d\TH:i" в "Y-m-d H:i:s"
            $this->date_start = str_replace('T', ' ', $this->date_start);
            return true;
        }
        return false;
    }

}
