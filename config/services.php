<?php

return [
    'wolf.db' => [
        'factory' => [\Wolf\Core\Db\DbFactory::class, 'create']
    ],
    'wolf.mail' => [
        'class' => \Wolf\Core\Mail\MailService::class
    ],
    'wolf.rest.routes' => [
        'class' => \Wolf\Core\Rest\Routes::class
    ],
    'wolf.entity.definition' => [
        'factory' => [\Wolf\Core\Entity\EntityDefinitionFactory::class, 'create']
    ],
    'wolf.entity.manager' => [
        'class' => \Wolf\Core\Entity\EntityManager::class,
        'arguments' => [
            '@wolf.entity.definition',
            '@wolf.db',
            '@wolf.entity.repository'
        ]
    ],
    'wolf.entity.repository' => [
        'class' => \Wolf\Core\Entity\EntityRepositoryLocator::class,
    ],
    'wolf.use_case_bus' => [
        'class' => \Wolf\Core\UseCase\UseCaseBus::class
    ],
    'wolf.helper.string' => [
        'class' => \Wolf\Core\Helper\StringHelper::class
    ],
    'wolf.helper.date' => [
        'class' => \Wolf\Core\Helper\DateHelper::class
    ],
];