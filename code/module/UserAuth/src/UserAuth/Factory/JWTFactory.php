<?php

declare(strict_types=1);

namespace UserAuth\Factory;

use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use UserAuth\Model\User;
use UserAuth\Model\JWT;

class JWTFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestName, ?array $options = null)
    {
        $obj = new $requestName();
        $obj->setSecret($container->get('JWT_SECRET'));
        $obj->setIssuer($container->get('domain'));
        return $obj;
    }
}
