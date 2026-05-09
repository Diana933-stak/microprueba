<?php

declare(strict_types=1);

use App\Controllers\RetroController;
use App\Controllers\SprintController;
use Slim\App;

return function (App $app, SprintController $sprintController, RetroController $retroController): void {
    $app->group('/api', function ($group) use ($sprintController, $retroController) {
        $group->post('/sprints', [$sprintController, 'create']);
        $group->get('/sprints', [$sprintController, 'index']);
        $group->get('/sprints/{id}', [$sprintController, 'show']);
        $group->put('/sprints/{id}', [$sprintController, 'update']);
        $group->delete('/sprints/{id}', [$sprintController, 'delete']);

        $group->post('/retrospectives', [$retroController, 'create']);
        $group->get('/retrospectives/sprint/{sprintId}', [$retroController, 'bySprint']);
        $group->get('/retrospectives/pending-actions', [$retroController, 'pending']);
        $group->patch('/retrospectives/{id}/complete', [$retroController, 'complete']);
        $group->put('/retrospectives/{id}', [$retroController, 'update']);
        $group->delete('/retrospectives/{id}', [$retroController, 'delete']);
        $group->get('/retrospectives/statistics', [$retroController, 'statistics']);
    });
};
