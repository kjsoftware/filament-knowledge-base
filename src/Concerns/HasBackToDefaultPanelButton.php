<?php

namespace Guava\FilamentKnowledgeBase\Concerns;

trait HasBackToDefaultPanelButton
{
    protected bool $disableBackToDefaultPanelButton = false;

    protected bool $openBackToDefaultPanelInNewTab = false;

    public function disableBackToDefaultPanelButton(bool $condition = true): static
    {
        $this->disableBackToDefaultPanelButton = $condition;

        return $this;
    }

    public function shouldDisableBackToDefaultPanelButton(): bool
    {
        return $this->evaluate($this->disableBackToDefaultPanelButton);
    }

    public function openBackToDefaultPanelInNewTab(bool $condition = true): static
    {
        $this->openBackToDefaultPanelInNewTab = $condition;

        return $this;
    }

    public function shouldOpenBackToDefaultPanelInNewTab(): bool
    {
        return $this->evaluate($this->openBackToDefaultPanelInNewTab);
    }
}
