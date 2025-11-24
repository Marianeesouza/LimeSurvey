<?php
/* @var $this ProjetosController */
/* @var $model Projetos */

$this->breadcrumbs=array(
	'Projetoses'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Projetos', 'url'=>array('index')),
	array('label'=>'Create Projetos', 'url'=>array('create')),
	array('label'=>'View Projetos', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Projetos', 'url'=>array('admin')),
);
?>

<h1>Update Projetos <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>