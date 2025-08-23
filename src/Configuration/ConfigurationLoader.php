<?php

declare(strict_types=1);

namespace Typesetterio\Typesetter\Configuration;

use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Yaml\Yaml;

class ConfigurationLoader
{
    private array $config = [];

    public function load(): void
    {
        $config = Yaml::parse(
            file_get_contents(__DIR__ . '/src/Matthias/config/config.yaml')
        );
        $extraConfig = Yaml::parse(
            file_get_contents(__DIR__ . '/src/Matthias/config/config_extra.yaml')
        );

        $configs = [$config, $extraConfig];

        $processor = new Processor();
        $databaseConfiguration = new LibraryConfiguration();
        $this->config = $processor->processConfiguration(
            $databaseConfiguration,
            $configs
        );
    }

    public function getConfig(string $name): mixed
    {
        return $this->config[$name] ?? false;
    }
}
