<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Calendar;
use yii\web\NotFoundHttpException;

class CalendarController extends Controller
{
    public function actionIndex()
    {
        $models = Calendar::find()->all();
        // Transform the models into FullCalendar-friendly array
        $events = [];
        foreach ($models as $model) {
            $events[] = [
                'id' => $model->id,
                'title' => $model->title,
                'start' => $model->start_datetime,   // now using full datetime
                'end' => $model->end_datetime,       // optional
                'type' => $model->type,
                'location' => $model->location,
                'eligibility' => $model->eligibility,
                'user_id' => $model->user_id,
                'color' => $this->getEventColor($model->type),
            ];
        }

            return $this->render('index', [
                'events' => $events,
            ]);
        }
    
    public function actionModal($id)
    {
        $model = Calendar::findOne($id); // or $this->findModel($id)
        $currentUserId = Yii::$app->user->id;
        $userlevel = Yii::$app->user->identity->level ?? 'default';

        return $this->renderAjax('modal', [
            'model' => $model,
            'currentUserId' => $currentUserId,
            'userlevel' => $userlevel,
        ]);
    }
    
    public function actionCreate()
    {
        $model = new Calendar();
        $returnUrl = Yii::$app->request->get('returnUrl', ['calendar/index']);

        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Event has been created.');
                return $this->redirect($returnUrl);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'returnUrl' => $returnUrl,
        ]);
    }  

    private function getEventColor($type)
    {
        switch ($type) {
            case 'AUD': return '#28B78D';  
            case 'ED':  return '#4AAAD8';  
            case 'AL':  return '#2E6EB5';  
            case 'MC':  return '#E65794';  
            case 'IL':  return '#D9912C';  
            case 'PH':  return '#83539C';  
            default:    return '#bdc3c7';  
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $returnUrl = Yii::$app->request->get('returnUrl', ['calendar/index']);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Event has been updated.');
            return $this->redirect($returnUrl);
        }

        return $this->render('update', [
            'model' => $model,
            'returnUrl' => $returnUrl,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();

        Yii::$app->session->setFlash('success', 'Event has been deleted.');

        $returnUrl = Yii::$app->request->get('returnUrl', ['calendar/index']);
        return $this->redirect($returnUrl);
    }

    protected function findModel($id){
        if (($model = Calendar::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}