<?php

namespace Guava\FilamentKnowledgeBase\Concerns;

use Closure;
use League\CommonMark\Environment\EnvironmentBuilderInterface;

trait CanConfigureCommonMark
{
    protected ?Closure $configureCommonMarkEnvironment = null;

    protected ?Closure $configureCommonMarkOptions = null;

    public function configureCommonMarkEnvironment(Closure|EnvironmentBuilderInterface $callback): static|EnvironmentBuilderInterface
    {
        if ($callback instanceof EnvironmentBuilderInterface) {
            if ($this->configureCommonMarkEnvironment) {
                return ($this->configureCommonMarkEnvironment)($callback);
            }

            return $callback;
        }

        $this->configureCommonMarkEnvironment = $callback;

        return $this;
    }

    public function configureCommonMarkOptions(Closure|array $callback): static|array
    {
        if (is_array($callback)) {
            if ($this->configureCommonMarkOptions) {
                return ($this->configureCommonMarkOptions)($callback);
            }

            return $callback;
        }

        $this->configureCommonMarkOptions = $callback;

        return $this;
    }
}
