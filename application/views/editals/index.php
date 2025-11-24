<?php
/* @var $this EditalsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'Editals',
);

$this->menu=array(
	array('label'=>'Create Editals', 'url'=>array('create')),
	array('label'=>'Manage Editals', 'url'=>array('admin')),
);
?>

<h1>Editals</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
