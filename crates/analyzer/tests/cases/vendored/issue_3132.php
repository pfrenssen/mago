<?php

declare(strict_types=1);

trait Issue3132BuildsTrait
{
    public function buildField(): mixed
    {
        if (!method_exists($this, 'build')) {
            return null;
        }

        return $this->build();
    }
}

abstract class Issue3132Base
{
    use Issue3132BuildsTrait;

    public function resolveField(mixed ...$arguments): mixed
    {
        if (!method_exists($this, 'resolve')) {
            throw new LogicException('Missing resolve().');
        }

        if (method_exists($this, 'hidden')) {
            return null;
        }

        return call_user_func_array([$this, 'resolve'], $arguments);
    }
}
