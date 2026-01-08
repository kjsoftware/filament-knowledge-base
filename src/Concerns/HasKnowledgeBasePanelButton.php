<?php

namespace Guava\FilamentKnowledgeBase\Concerns;

trait HasKnowledgeBasePanelButton
{
    protected bool $disableKnowledgeBasePanelButton = false;

    protected bool $openKnowledgeBasePanelInNewTab = false;

    public function disableKnowledgeBasePanelButton(bool $condition = true): static
    {
        $this->disableKnowledgeBasePanelButton = $condition;

        return $this;
    }

    public function shouldDisableKnowledgeBasePanelButton(): bool
    {
        return $this->evaluate($this->disableKnowledgeBasePanelButton);
    }

    public function openKnowledgeBasePanelInNewTab(bool $condition = true): static
    {
        $this->openKnowledgeBasePanelInNewTab = $condition;

        return $this;
    }

    public function shouldOpenKnowledgeBasePanelInNewTab(): bool
    {
        return $this->evaluate($this->openKnowledgeBasePanelInNewTab);
    }
}
