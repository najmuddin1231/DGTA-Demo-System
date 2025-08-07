<?php

namespace app\controllers;

use app\models\Buletin;
use app\models\RegistrationForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\Department;
use app\models\User;
use app\models\Calendar;

/** @var yii\web\View $this */

class SiteController extends Controller
{
    public $layout = 'main';
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post', 'get'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * @return string|\yii\web\Response
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $buletins = Buletin::find()->all();
        $departmentCount = Department::find()->count();
        $totalUser = User::find()->count();

        $calendarModels = Calendar::find()->all();
        $events = [];

        foreach ($calendarModels as $model) {
            $events[] = [
                'id' => $model->id,
                'title' => $model->title,
                'start' => date('c', strtotime($model->start_datetime)), // ISO 8601
                'end' => $model->end_datetime ? date('c', strtotime($model->end_datetime)) : null,
                'type' => $model->type,
                'location' => $model->location,
                'eligibility' => $model->eligibility,
                'user_id' => $model->user_id,
                // 🎨 Add this:
                'color' => match ($model->type) {
                    'ED' => '#4AAAD8', // Bootstrap Blue
                    'PH' => '#83539C', // Bootstrap Red
                    default => '#6c757d', // Bootstrap Grey
                },
            ];
        }

        return $this->render('index', [
            'buletins' => $buletins,
            'departmentCount' => $departmentCount,
            'totalUser' => $totalUser,
            'events' => $events, // this matches Json::encode($events)
        ]);
    }

    public function actionIndex2()
    {
        return $this->render('index2');
    }


    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        $this->layout = 'basic';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionRegister()
    {
        $model = new RegistrationForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Create new user
            $user = new User();
            $user->username = $model->username;
            $user->password_hash = Yii::$app->security->generatePasswordHash($model->password);
            $user->name = $model->name;
            $user->department = $model->department;
            $user->rank = $model->rank;
            $user->roles = $model->roles;
            $user->designation = $model->designation;

            // Generate auth key
            $user->generateAuthKey();

            if ($user->save()) {
                // User successfully created, you can log them in or show a success message
                Yii::$app->session->setFlash('success', 'User has been created.');
                return $this->redirect(['site/index']);
            }
        }

        return $this->render('register', ['model' => $model]);
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
