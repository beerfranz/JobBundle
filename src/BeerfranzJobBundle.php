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
                        ->arrayNode('api_platform')
                            ->addDefaultsIfNotSet()
                            ->children()
                                ->booleanNode('enabled')
                                    ->defaultFalse()
                                    ->info('Enable API Platform integration for the job entity.')
                                ->end()
                                ->arrayNode('job')
                                    ->addDefaultsIfNotSet()
                                    ->children()
                                        ->scalarNode('state_provider')
                                            ->defaultNull()
                                            ->info('Service id of the StateProvider for the Job resource.')
                                        ->end()
                                        ->scalarNode('state_processor')
                                            ->defaultNull()
                                            ->info('Service id of the StateProcessor for the Job resource.')
                                        ->end()
                                    ->end()
                                ->end()
                            ->end()
                        ->end()
                    ->end()
        ;
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->parameters()
            ->set('beerfranz_job.entity_class', $config['entity_class'])
            ->set('beerfranz_job.api_platform.job.state_provider', $config['api_platform']['job']['state_provider'])
            ->set('beerfranz_job.api_platform.job.state_processor', $config['api_platform']['job']['state_processor'])
        ;

        $container->import('../config/services.yaml');

        if ($config['api_platform']['enabled'] && $builder->hasExtension('api_platform')) {
            $container->import('../config/api_platform.yaml');
        }
    }
}
