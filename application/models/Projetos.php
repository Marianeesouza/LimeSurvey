<?php

/**
 * This is the model class for table "projetos".
 *
 * The followings are the available columns in table 'projetos':
 * @property integer $id
 * @property string $titulo
 * @property string $coordenador
 * @property string $email_coordenador
 * @property integer $estimativa_conclusao
 * @property integer $horas_atuais
 * @property string $status
 * @property integer $edital_id
 *
 * The followings are the available model relations:
 * @property Edital $edital
 */
class Projetos extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'projetos';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('titulo, edital_id', 'required'),
			array('estimativa_conclusao, horas_atuais, edital_id', 'numerical', 'integerOnly'=>true),
			array('titulo', 'length', 'max'=>255),
			array('coordenador, email_coordenador', 'length', 'max'=>100),
			array('status', 'length', 'max'=>12),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, titulo, coordenador, email_coordenador, estimativa_conclusao, horas_atuais, status, edital_id', 'safe', 'on'=>'search'),
		);
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'edital' => array(self::BELONGS_TO, 'Editals', 'edital_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'titulo' => 'Titulo',
			'coordenador' => 'Coordenador',
			'email_coordenador' => 'Email Coordenador',
			'estimativa_conclusao' => 'Estimativa Conclusao',
			'horas_atuais' => 'Horas Atuais',
			'status' => 'Status',
			'edital_id' => 'Edital',
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('titulo',$this->titulo,true);
		$criteria->compare('coordenador',$this->coordenador,true);
		$criteria->compare('email_coordenador',$this->email_coordenador,true);
		$criteria->compare('estimativa_conclusao',$this->estimativa_conclusao);
		$criteria->compare('horas_atuais',$this->horas_atuais);
		$criteria->compare('status',$this->status,true);
		$criteria->compare('edital_id',$this->edital_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Projetos the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
