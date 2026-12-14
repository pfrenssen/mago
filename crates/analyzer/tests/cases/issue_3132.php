<?php

declare(strict_types=1);

final class Issue3132Child extends Issue3132Base
{
    public function __construct(
        private readonly string $prefix,
    ) {}

    protected function resolve(string $langcode): string
    {
        return $this->prefix . $langcode;
    }

    protected function build(): string
    {
        return 'built';
    }

    // An ancestor cannot call a private method of a descendant.
    // @mago-expect analysis:unused-method
    private function hidden(): string
    {
        return 'hidden';
    }

    // @mago-expect analysis:unused-method
    protected function unrelated(): string
    {
        return 'unrelated';
    }
}
