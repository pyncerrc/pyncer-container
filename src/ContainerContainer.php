<?php
namespace Pyncer\Container;

use Pyncer\Container\ContainerInterface;

class ContainerContainer implements ContainerInterface
{
    public function __construct(
        protected ContainerInterface $container,
    ) {}

    public function get(string $id): mixed
    {
        return $this->container->get($id);
    }
    public function set(string $id, mixed $value): static
    {
        return $this->container->set($id, $value);
    }

    public function has(string $id): bool
    {
        return $this->container->has($id);
    }
}
