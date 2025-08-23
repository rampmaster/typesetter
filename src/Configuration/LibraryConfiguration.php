<?php

declare(strict_types=1);

namespace Typesetterio\Typesetter\Configuration;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class LibraryConfiguration implements ConfigurationInterface
{
    /**
     * @inheritDoc
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('typesetter');

        $rootNode = $treeBuilder->getRootNode();

        return $treeBuilder;
    }
}
