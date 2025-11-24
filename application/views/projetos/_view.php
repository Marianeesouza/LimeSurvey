<?php
/* @var $this ProjetosController */
/* @var $data Projetos */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id'=>$data->id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('titulo')); ?>:</b>
	<?php echo CHtml::encode($data->titulo); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('coordenador')); ?>:</b>
	<?php echo CHtml::encode($data->coordenador); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('email_coordenador')); ?>:</b>
	<?php echo CHtml::encode($data->email_coordenador); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('estimativa_conclusao')); ?>:</b>
	<?php echo CHtml::encode($data->estimativa_conclusao); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('horas_atuais')); ?>:</b>
	<?php echo CHtml::encode($data->horas_atuais); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('status')); ?>:</b>
	<?php echo CHtml::encode($data->status); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('edital_id')); ?>:</b>
	<?php echo CHtml::encode($data->edital ? $data->edital->nome : 'Não definido'); ?>
	<br />


	<?php 
        echo CHtml::link(
            'Enviar Formulário',
            Yii::app()->createUrl("projetos/enviarFormulario", array("id"=>$data->id)), 
            array('class' => 'btn btn-success btn-sm')
        ); 
    ?>

</div>