<?php

namespace Wolf\Core\Mvc\Controller;

use Wolf\Core\Entity\Definition\Relation;
use \WP_REST_Request;
use Wolf\Core\Entity\EntityService;

class EntityController extends AbstractController
{
    protected $identifierName = 'id';

    protected $entityName;

    protected $entityService;

    protected $usePagination = true;

    public function itemsAction($request)
    {
        $filters = $this->buildFilters($request);


        $sort = $request->get_param('sort');
        $order = $request->get_param('order') === 'desc' ? 'desc' : 'asc';
        $fields = $this->extractFieldsFromRequest($request);

        $entityService = $this->getEntityService();

        if ($this->usePagination) {
            $page = max(1, (int) ($request->get_param('page') ?? 1));
            $size = min(100, max(1, (int) ($request->get_param('size') ?? 10)));
        } else {
            $page = null;
            $size = null;
        }
        $entities = $entityService->items($filters, $page, $size, $sort, $order);

        $total = $entityService->count($filters);

        return [
            'items' => $this->serializeCollection($entities, $fields),
            'total' => $total,
            'page' => $page,
            'size' => $size
        ];
    }

    public function itemAction($request)
    {
        $id = $this->getIdentifierValue($request);
        $fields = $this->extractFieldsFromRequest($request);

        $entity = $this->getEntityService()->item($id);

        if (!$entity) {
            throw new \Exception("Entity with ID {$id} not found.");
        }
        $item = $this->serializeItem($entity, $fields);

        return $item;
    }

    public function createAction($request)
    {
        $body = $request->get_json_params();
        $data = $this->prepareDataFromRequest($body, $request);
        $fields = $this->extractFieldsFromRequest($request);

        $entity = $this->getEntityService()->create($data);
        return $this->serializeItem($entity, $fields);
    }

    public function updateAction($request)
    {
        $id = $this->getIdentifierValue($request);
        $fields = $this->extractFieldsFromRequest($request);

        $body = $request->get_json_params();
        $data = $this->prepareDataFromRequest($body, $request);

        $entity = $this->getEntityService()->update($id, $data);
        return $this->serializeItem($entity, $fields);
    }

    public function deleteAction($request)
    {
        $id = $this->getIdentifierValue($request);
        $this->getEntityService()->delete($id);
        return ['success' => true];
    }

    public function bulkCreateAction($request)
    {
        $body = $request->get_json_params();
        $createdItems = [];
        foreach ($body as $itemData) {
            $data = $this->prepareDataFromRequest($itemData, $request);
            $createdItems[] = $this->getEntityService()->create($data);
        }
        $fields = $this->extractFieldsFromRequest($request);
        return $this->serializeCollection($createdItems, $fields);
    }

    public function bulkUpdateAction($request)
    {
        $body = $request->get_json_params();
        $updatedItems = [];
        foreach ($body as $itemData) {
            if (!isset($itemData[$this->identifierName])) {
                continue; // Skip items without identifier
            }
            $id = $itemData[$this->identifierName];
            $data = $this->prepareDataFromRequest($itemData, $request);
            $updatedItems[] = $this->getEntityService()->update($id, $data);
        }
        $fields = $this->extractFieldsFromRequest($request);
        return $this->serializeCollection($updatedItems, $fields);
    }

    public function bulkDeleteAction($request)
    {
        $body = $request->get_json_params();
        foreach ($body as $id) {
            $this->getEntityService()->delete($id);
        }
        return ['success' => true];
    }

    public function permissionsCheck($request)
    {
        // By default, allow all actions. This can be overridden in child controllers for specific permission checks.
        return true;
    }

    protected function getIdentifierValue($request)
    {
        return $request->get_param($this->identifierName);
    }

    protected function getEntityService()
    {
        if (!$this->entityService) {
            $this->entityService = $this->buildEntityService();

        }
        return $this->entityService;
    }

    protected function buildEntityService()
    {
        $entityManager = $this->getService('wolf.entity.manager');
        $service = new EntityService($entityManager);
        $service->setEntityName($this->entityName);
        return $service;
    }

    protected function buildFilters($request)
    {
        $queryParams = $request->get_query_params();
        if (!isset($queryParams['filters']) || !$queryParams['filters']) {
            return [];
        }
        $segments = explode(';', $queryParams['filters']);
        $filters = [];
        foreach ($segments as $segment) {
            $parts = explode(':', $segment);
            $count = count($parts);
            if ($count === 2) {
                $filters[$parts[0]]['eq'] = $parts[2];
            } elseif ($count === 3) {
                $filters[$parts[0]][$parts[1]] = $parts[2];
            } else {
                throw new \Exception("Invalid filter format: {$segment}");
            }
        }
        return $filters;
    }

    /**
     * Prepares data for create/update actions based on the request. This method can be overridden in the child controller to customize data preparation.
     * @param array $body
     * @param \WP_REST_Request $request
     * @return array
     */
    protected function prepareDataFromRequest(array $body, WP_REST_Request $request)
    {
        $data = [];
        $definition = $this->getEntityService()->getDefinition();
        foreach ($definition['fields'] as $name => $field) {
            if ($name === $this->identifierName) {
                continue; // Skip identifier field
            }
            if ($field['readonly'] ?? false) {
                continue; // Skip readonly fields
            }
            if (isset($body[$name])) {
                $data[$name] = $body[$name];
            }
        }
        return $data;
    }

    protected function serializeCollection($entities, array $fields = [])
    {
        // This method can be overridden in the child controller to customize collection serialization
        return array_map(function ($entity) use ($fields) {
            return $this->serializeItem($entity, $fields);
        }, $entities);
    }

    protected function serializeItem($entity)
    {
        $data = [];
        $definition = $this->getEntityService()->getDefinition();
        foreach ($definition['fields'] as $name => $field) {
            $data[$name] = $entity->$name;
        }
        if (isset($definition['relations'])) {
            foreach ($definition['relations'] as $name => $relation) {
                if (isset($entity->{$name})) {
                    $data[$name] = $entity->{$name};
                }
            }
        }
        return $data;
    }

    private function extractFieldsFromRequest($request)
    {
        $fieldsParam = $request->get_query_params()['fields'] ?? null;
        if (!$fieldsParam) {
            return [];
        }
        $paths = array_map('trim', explode(',', $fieldsParam));
        $fields = [];
        foreach ($paths as $path) {
            $parts = explode('.', $path);
            if (count($parts) === 1) {
                $fields[$parts[0]] = true;
            } elseif (count($parts) === 2) {
                $fields[$parts[0]] = [
                    $parts[1] => true
                ];
            }
        }
        return $fields;
    }

}