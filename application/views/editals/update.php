<?php
/* @var $this EditalsController */
/* @var $model Editals */

$this->breadcrumbs=array(
	'Editals'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Editals', 'url'=>array('index')),
	array('label'=>'Create Editals', 'url'=>array('create')),
	array('label'=>'View Editals', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Editals', 'url'=>array('admin')),
);
?>

<h1>Update Editals <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model'=>$model)); ?>