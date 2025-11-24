<?php
/* @var $this EditalsController */
/* @var $model Editals */

$this->breadcrumbs=array(
	'Editals'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Editals', 'url'=>array('index')),
	array('label'=>'Create Editals', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#editals-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Editals</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search','#',array('class'=>'search-button')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search',array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'editals-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
		'nome',
		'descricao',
		// 'programa_id',

		// Nova coluna para mostrar o nome do programa
        array(
            'name'=>'programa_id', // ou só 'Edital' se quiser como label
            'header'=>'Programa',
            'value'=>'$data->programa ? $data->programa->nome : "Não definido"',
            'filter'=>CHtml::listData(Programa::model()->findAll(), 'id', 'nome'), // filtro dropdown
        ),

		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
