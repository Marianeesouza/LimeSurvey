<?php
/* @var $this EditalsController */
/* @var $model Editals */

$this->breadcrumbs=array(
	'Editals'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Editals', 'url'=>array('index')),
	array('label'=>'Create Editals', 'url'=>array('create')),
	array('label'=>'Update Editals', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Editals', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Editals', 'url'=>array('admin')),
);
?>

<h1>View Editals #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'nome',
		'descricao',
		'programa_id',
	),
)); ?>
