<?php
/* @var $this ProjetosController */
/* @var $model Projetos */

$this->breadcrumbs=array(
	'Projetoses'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Projetos', 'url'=>array('index')),
	array('label'=>'Manage Projetos', 'url'=>array('admin')),
);
?>

<h1>Create Projetos</h1>

<?php $this->renderPartial('_form', array('model'=>$model, 'editais'=>$editais)); ?>