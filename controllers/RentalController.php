<?php

namespace app\controllers;

use Yii;
use app\models\Rental;
use app\models\RentalSearch;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class RentalController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']], // только авторизованные
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new Rental();
        $model->bike_id = $this->request->get('bike_id');

        if ($model->load($this->request->post())) {
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = Yii::$app->user->id;
                $model->status_id = 1; // «Активно»
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load($this->request->post())) {
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = Yii::$app->user->id;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    // находит заявку и не пускает к чужой (view, update, delete)
    protected function findModel($id)
    {
        $model = Rental::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Заявка не найдена.');
        }

        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Это чужая заявка.');
        }

        return $model;
    }
}