<?php

namespace app\controllers;

use app\models\Bike;
use app\models\BikeSearch;
use app\models\BikeType;
use app\models\BikeStatus;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * BikeController implements the CRUD actions for Bike model.
 */
class BikeController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new BikeSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Bike();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        $types = ArrayHelper::map(BikeType::find()->all(), 'id', 'type');
        $statuses = ArrayHelper::map(BikeStatus::find()->all(), 'id', 'status');

        return $this->render('create', [
            'model' => $model,
            'types' => $types,
            'statuses' => $statuses,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $types = ArrayHelper::map(BikeType::find()->all(), 'id', 'type');
        $statuses = ArrayHelper::map(BikeStatus::find()->all(), 'id', 'status');

        return $this->render('update', [
            'model' => $model,
            'types' => $types,
            'statuses' => $statuses,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Bike::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}