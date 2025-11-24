<?php
/* @var $this ProjetosController */
/* @var $data Projetos */
?>

<div class="view mb-4 p-3 border rounded shadow-sm"> 

    <div class="linha-info"> 
        <b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
        <?php echo CHtml::encode($data->id); ?>
    </div>

    <div class="linha-info">
        <b><?php echo CHtml::encode($data->getAttributeLabel('titulo')); ?>:</b>
        <?php echo CHtml::link(CHtml::encode($data->titulo), array('view', 'id'=>$data->id)); ?>
    </div>

    <div class="linha-info">
        <b><?php echo CHtml::encode($data->getAttributeLabel('coordenador')); ?>:</b>
        <?php echo CHtml::encode($data->coordenador); ?>
    </div>

    <div class="linha-info">
        <b><?php echo CHtml::encode($data->getAttributeLabel('email_coordenador')); ?>:</b>
        <?php echo CHtml::encode($data->email_coordenador); ?>
    </div>

    <div class="linha-info">
        <b><?php echo CHtml::encode($data->getAttributeLabel('estimativa_conclusao')); ?>:</b>
        <?php echo CHtml::encode($data->estimativa_conclusao); ?>
    </div>

    <div class="linha-info">
        <b><?php echo CHtml::encode($data->getAttributeLabel('horas_atuais')); ?>:</b>
        <?php echo CHtml::encode($data->horas_atuais); ?>
    </div>

    <div class="linha-info mb-3"> <b><?php echo CHtml::encode($data->getAttributeLabel('status')); ?>:</b>
        <span><?php echo CHtml::encode($data->status); ?></span>
    </div>

    <?php 
        echo CHtml::link(
            'Enviar Formulário',
            Yii::app()->createUrl("projetos/enviarFormulario", array("id"=>$data->id)), 
            array('class' => 'btn btn-success btn-sm')
        ); 
    ?>

</div>