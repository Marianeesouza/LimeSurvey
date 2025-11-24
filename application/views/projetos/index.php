<?php
/* @var $this ProjetosController */
/* @var $model Projetos */ // ESPERAMOS O MODEL para CGridView

// CORREÇÃO: Caminho do CSS (usando '/' e assumindo pasta 'assets')
Yii::app()->clientScript->registerCssFile(
    Yii::app()->baseUrl . '/application/views/projetos/projetos.css'
);

$this->breadcrumbs=array(
    'Projetos',
);

$this->menu=array(
    array('label'=>'Cadastrar Novo Projeto', 'url'=>array('create')),
    array('label'=>'Gerenciar Projetos (Admin)', 'url'=>array('admin')),
);
?>

<h1>Gerenciamento de Projetos</h1>

<?php
// CÓDIGO PARA EXIBIR MENSAGENS FLASH (SUCESSO/ERRO)
foreach(Yii::app()->user->getFlashes() as $key => $message) {
    $alertClass = ($key === 'success') ? 'alert-success' : 'alert-danger';
    echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
    echo $message;
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
}
?>

<?php
echo CHtml::link(
    'Cadastrar Novo Projeto', 
    array('create'),
    array(
        'class' => 'btn btn-primary mb-4 me-2', // Classes do seu tema
        'style' => 'display: inline-flex; align-items: center; gap: 6px;'
    )
);
?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id'=>'projetos-grid',
    'dataProvider'=>$model->search(),
    'filter'=>$model,
    // O estilo de bordas e listras será aplicado (itemsCssClass)
    'itemsCssClass' => 'table table-bordered table-striped table-hover', 
    
    'columns'=>array(
        array('name'=>'id', 'headerHtmlOptions' => array('style' => 'width: 50px;')),
        array(
            'name'=>'titulo',
            'type'=>'raw',
            'value'=>'CHtml::link(CHtml::encode($data->titulo), array("view", "id"=>$data->id))',
        ),
        'coordenador',
        'email_coordenador',
		'estimativa_conclusao',
        'status',
        'horas_atuais',

        // Nova coluna para mostrar o nome do edital
        array(
            'name'=>'edital_id', // ou só 'Edital' se quiser como label
            'header'=>'Edital',
            'value'=>'$data->edital ? $data->edital->nome : "Não definido"',
            'filter'=>CHtml::listData(Edital::model()->findAll(), 'id', 'nome'), // filtro dropdown
        ),

        array(
            'header'=>'Ações',
            'type'=>'raw',
            'value'=>'CHtml::link(
                "Enviar E-mail", 
                Yii::app()->createUrl("projetos/enviarFormulario", array("id"=>$data->id)),
                array("class"=>"btn btn-success btn-sm")
            )',
            'htmlOptions'=>array('style'=>'width: 150px; text-align: center;'),
            'filter'=>false, 
        ),
    ),
)); ?>