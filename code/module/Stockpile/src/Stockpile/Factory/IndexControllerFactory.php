<?php

declare(strict_types=1);

namespace Stockpile\Factory;

use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Void\ArrayObject;
use Stockpile\Controller\IndexController;
use Application\Model\Breadcrumbs;

class IndexControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestName, ?array $options = null)
    {
        $obj = new IndexController();
        $config = $container->get('config');

        $obj->setMetadata($container->get('OldHealthCanadaMetadata'));
        $obj->setBreadcrumbObj($container->get(Breadcrumbs::class));

        return $obj;
    }
}
