<?php
/* @var $this ProgramaController */
/* @var $model Programa */

$this->breadcrumbs=array(
	'Programas'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Programa', 'url'=>array('index')),
	array('label'=>'Create Programa', 'url'=>array('create')),
	array('label'=>'View Programa', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Programa', 'url'=>array('admin')),
);
?>

<h1>Update Programa <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>