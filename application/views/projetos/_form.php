<?php
/* @var $this ProjetosController */
/* @var $model Projetos */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'projetos-form',
	// Please note: When you enable ajax validation, make sure the corresponding
	// controller action is handling ajax validation correctly.
	// There is a call to performAjaxValidation() commented in generated controller code.
	// See class documentation of CActiveForm for details on this.
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'titulo'); ?>
		<?php echo $form->textField($model,'titulo',array('size'=>60,'maxlength'=>255, 'class'=>'form-control')); ?>
		<?php echo $form->error($model,'titulo'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'coordenador'); ?>
		<?php echo $form->textField($model,'coordenador',array('size'=>60,'maxlength'=>100, 'class'=>'form-control')); ?>
		<?php echo $form->error($model,'coordenador'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'email_coordenador'); ?>
		<?php echo $form->textField($model,'email_coordenador',array('size'=>60,'maxlength'=>100, 'class'=>'form-control')); ?>
		<?php echo $form->error($model,'email_coordenador'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'estimativa_conclusao'); ?>
		<?php echo $form->numberField($model,'estimativa_conclusao', array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'estimativa_conclusao'); ?>
	</div>

	<!-- <div class="row">
		<?php echo $form->labelEx($model,'horas_atuais'); ?>
		<?php echo $form->textField($model,'horas_atuais'); ?>
		<?php echo $form->error($model,'horas_atuais'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'status'); ?>
		<?php echo $form->textField($model,'status',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'status'); ?>
	</div> -->

	<div class="row">
		<?php echo $form->labelEx($model,'edital_id'); ?>
		<?php echo $form->dropDownList($model,'edital_id',$editais, array('prompt'=>'Selecione um Edital')); ?>
		<?php echo $form->error($model,'edital_id'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton(
			$model->isNewRecord ? 'Cadastrar Projeto' : 'Salvar Alterações',
			array('class' => 'btn btn-primary')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->