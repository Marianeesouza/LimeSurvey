<?php

class ProjetosController extends LSYii_Controller
{
	/**
     * @var array the breadcrumbs of the current page. The value of this property will
     * be used to populate the CMenu::items property of the widget.
     */
    public $breadcrumbs = array();

    /**
     * @var array context menu items. This property will be assigned to CMenu::items.
     */
    public $menu = array();

	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			//'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update', 'enviarFormulario', 'receberMetricasEnd'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete'),
				'users'=>array('admin'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model'=>$this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	// public function actionCreate()
	// {
	// 	$model=new Projetos;

	// 	// Uncomment the following line if AJAX validation is needed
	// 	// $this->performAjaxValidation($model);

	// 	if(isset($_POST['Projetos']))
	// 	{
	// 		$model->attributes=$_POST['Projetos'];
	// 		if($model->save())
	// 			$this->redirect(array('view','id'=>$model->id));
	// 	}

	// 	$this->render('create',array(
	// 		'model'=>$model,
	// 	));
	// }

	public function actionCreate()
	{
		$model = new Projetos;

		if(isset($_POST['Projetos']))
		{
			$model->attributes = $_POST['Projetos'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		// Lista de editais para o dropdown
		$editais = CHtml::listData(Editals::model()->findAll(), 'id', 'nome');

		$this->render('create', array(
			'model' => $model,
			'editais' => $editais, // importante passar para a view
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Projetos']))
		{
			$model->attributes=$_POST['Projetos'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**
	 * Lists all models.
	 */
	// public function actionIndex()
	// {

	// 	$dataProvider=new CActiveDataProvider('Projetos');
	// 	$this->render('index',array(
	// 		'dataProvider'=>$dataProvider,
	// 	));
	// }

	/**
	 * Lists and Manages all models (now serving as the main index).
	 */
	public function actionIndex()
	{
		$model=new Projetos('search');
		$model->unsetAttributes();// limpa valores default
		if(isset($_GET['Projetos']))
			$model->attributes=$_GET['Projetos'];

		// Manda o Model para a View, permitindo CGridView
		$dataProvider=new CActiveDataProvider('Projetos');
		$this->render('index',array(
			'model'=>$model,
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Projetos('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Projetos']))
			$model->attributes=$_GET['Projetos'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Envia o formulário de métricas do LimeSurvey para o e-mail do Coordenador.
	 * @param integer $id o ID do projeto
	 */
	public function actionEnviarFormulario($id)
	{
		$surveyId = Yii::app()->params['surveyMetricsId']; 
		$model = $this->loadModel($id);
		$projectIdParam = Yii::app()->params['trackingParamName'];

		// Link da pesquisa
		$surveyUrl = Yii::app()->createAbsoluteUrl('survey/index', array(
			'sid' => $surveyId,
			$projectIdParam => $model->id,
		));

		// Corpo do email
		$subject = "Formulário de Acompanhamento: Projeto #{$model->id} - {$model->titulo}";

		$body  = "<!DOCTYPE html>
		<html>
		<head>
			<meta charset='UTF-8'>
			<style>
				body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
				.container { max-width: 600px; margin: 0 auto; padding: 20px; }
				.button { display: inline-block; padding: 10px 20px; background-color: #007bff; 
						color: white; text-decoration: none; border-radius: 5px; margin: 15px 0; }
				.footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; 
						font-size: 14px; color: #666; }
			</style>
		</head>
		<body>
			<div class='container'>
				<p>Prezado(a) Coordenador(a) <strong>{$model->coordenador}</strong>,</p>
				
				<p>Por favor, preencha o formulário de métricas para o projeto:</p>
				
				<div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 15px 0;'>
					<strong>{$model->titulo}</strong>
				</div>
				
				<p>Acesse o formulário pelo link abaixo:</p>
				
				<a href='$surveyUrl' class='button'>Acessar Formulário</a>
				
				<p>Ou copie e cole este link em seu navegador:<br>
				<small>$surveyUrl</small></p>
				
				<div class='footer'>
					<p>Atenciosamente,<br>Sistema de Gestão de Projetos</p>
				</div>
			</div>
		</body>
		</html>";

		// instancia o LimeMailer
		$mail = LimeMailer::getInstance(LimeMailer::ResetBase);

		$mail->isHTML(true); 									// Define o formato HTML
		$mail->CharSet = 'UTF-8'; 								// Define charset UTF-8
		$mail->IsSMTP();                     					// define que o e-mail será enviado via SMTP
		$mail->Host       = Yii::app()->params['smtpHost'];		// Host (ex: smtp.gmail.com)
		$mail->Port       = Yii::app()->params['smtpPort'];     // Porta
		$mail->SMTPSecure = Yii::app()->params['smtpSecure'];   // Protocolo (tls/ssl)
		$mail->SMTPAuth   = true;              					// Habilita Autenticação
		$mail->Username   = Yii::app()->params['smtpUsername']; // E-mail completo
		$mail->Password   = Yii::app()->params['smtpAppPassword']; // Senha de App (ou normal)
		
		// Configuração Body, Subject
		$mail->Subject = $subject;
		$mail->Body = $body;
		
		// Remetente
		$adminName = Yii::app()->params['adminSenderName'];
		$mail->setFrom($mail->Username, $adminName); 
		
		// Destinatário
		$mail->addAddress($model->email_coordenador, $model->coordenador);

		// Envio do e-mail
		if ($mail->sendMessage()) {
			Yii::app()->user->setFlash('success', "E-mail enviado com sucesso para: {$model->email_coordenador}.");
		} else {
			// Exibe o erro de autenticação/conexão
			$errorMessage = $mail->getError();
			Yii::app()->user->setFlash('error', "Falha no envio! Motivo: <b>{$errorMessage}</b>");
		}

		$this->redirect(array('index'));
	}

	/**
	 * Recebe os dados da resposta via redirecionamento (END-URL) e atualiza o Projeto.
	 * Este método é o ponto final da POC de integração.
	 */
	public function actionReceberMetricasEnd()
	{
		// ler os parâmetros da URL
		$projectId = Yii::app()->request->getQuery('projid');
		$novoStatus = Yii::app()->request->getQuery('status');
		$novasHoras = (int)Yii::app()->request->getQuery('horas');
		
		if (empty($projectId)) {
			// Se o ID não veio (erro de LEM), redireciona com erro
			Yii::app()->user->setFlash('error', 'Falha na atualização: ID do Projeto ausente no formulário.');
			$this->redirect(array('index'));
		}

		// busca o projeto no BD
		$model = Projetos::model()->findByPk($projectId);

		if ($model === null) {
			Yii::app()->user->setFlash('error', "Projeto ID {$projectId} não encontrado para atualização.");
			$this->redirect(array('index'));
		}
		
		// O valor do status deve ser mapeado (ex: 'AO02' do formulário para 'Concluído' no BD)
		$mapa = [
			'AO01' => 'Em Andamento',
			'AO02' => 'Concluído',
		];

		if (array_key_exists($novoStatus, $mapa)) {
			$statusMapeado = $mapa[$novoStatus];
		} else {
			$statusMapeado = $model->status; // mantém o atual
		}

		
		// atualiza os campos do modelo
		$model->status = $statusMapeado; 
		$model->horas_atuais = $novasHoras; 
		
		// salva o modelo atualizado
		if ($model->save()) {
			Yii::app()->user->setFlash('success', "O projeto <b>{$model->titulo}</b> foi atualizado para Status: {$statusMapeado} e Horas: {$novasHoras}.");
		} else {
			Yii::app()->user->setFlash('error', "Erro ao salvar o projeto no BD. Validação falhou.");
		}
		
		// Redireciona o usuário para a tela principal (index) para ver o resultado
		$this->redirect(array('index'));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Projetos the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Projetos::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Projetos $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='projetos-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
