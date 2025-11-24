<?php
/* @var $this EditalsController */
/* @var $model Editals */

$this->breadcrumbs=array(
	'Editals'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Editals', 'url'=>array('index')),
	array('label'=>'Manage Editals', 'url'=>array('admin')),
);
?>

<h1>Create Editals</h1>

<?php $this->renderPartial('_form', array('model'=>$model, 'programas'=>$programas)); ?>