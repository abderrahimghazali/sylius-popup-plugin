<?php

declare(strict_types=1);

namespace Abderrahim\SyliusPopupPlugin\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('sylius_popup');

        $treeBuilder->getRootNode()
            ->children()
                ->booleanNode('newsletter_subscription')
                    ->defaultTrue()
                    ->info('Subscribe emails captured by popups to the Sylius newsletter. Disable it when your own listener handles sylius_popup.email_captured.')
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
