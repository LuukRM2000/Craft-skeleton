<?php

namespace modules;

use Craft;

class Module extends \yii\base\Module
{
    public function init(): void
    {
        Craft::setAlias('@modules', __DIR__);

        if (Craft::$app->getRequest()->getIsConsoleRequest()) {
            $this->controllerNamespace = 'modules\\console\\controllers';
        } else {
            $this->controllerNamespace = 'modules\\controllers';
        }

        parent::init();

        $view = Craft::$app->getView();
        $this->registerEventListeners();
    }

    protected function registerEventListeners(): void
    {

    }
}
