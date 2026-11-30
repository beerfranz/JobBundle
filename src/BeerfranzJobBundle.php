<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle;

use Beerfranz\JobBundle\Entity\Job;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class BeerfranzJobBundle extends AbstractBundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
                    ->children()
                        ->scalarNode('entity_class')
                            ->defaultValue(Job::class)
                            ->info('The fully qualified class name of the job entity.')
                            ->cannotBeEmpty()
                        ->end()
                        ->booleanNode('api_platform')
                            ->defaultFalse()
                            ->info('Enable API Platform integration for the job entity.')
                        ->end()
                    ->end()
        ;
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->parameters()
            ->set('beerfranz_job.entity_class', $config['entity_class'])
        ;

        $container->import('../config/services.yaml');

        if ($config['api_platform'] && $builder->hasExtension('api_platform')) {
            $container->import('../config/api_platform.yaml');
        }
    }
}
