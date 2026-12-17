<?php

namespace App\Http\Routing;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

class ModuleDispatcher
{
    public function __invoke(Request $request): mixed
    {
        $module = $request->route('module');
        $controller = $request->route('controller') ?? 'index';
        $action = $request->route('action') ?? 'index';

        $class = 'App\\Http\\Controllers\\'.Str::studly($module).'\\'.Str::studly($controller).'Controller';

        abort_unless(class_exists($class) && $this->isAction($class, $action), 404);

        $parameters = array_merge($request->all(), $this->parseParams($request->route('params')));

        $this->ensureParametersMatch(new ReflectionMethod($class, $action), $parameters);

        return app()->call("$class@$action", $parameters);
    }

    /**
     * Only public methods written in the controller itself are actions, so
     * inherited and magic methods can't be called from the URL.
     */
    private function isAction(string $class, string $action): bool
    {
        $reflection = new ReflectionClass($class);

        if (! $reflection->isInstantiable() || ! $reflection->hasMethod($action) || str_starts_with($action, '__')) {
            return false;
        }

        $method = $reflection->getMethod($action);

        return $method->isPublic()
            && ! $method->isStatic()
            && $method->getDeclaringClass()->getName() === $reflection->getName();
    }

    /**
     * Turn "key/value/key/value" into ['key' => 'value'].
     */
    private function parseParams(?string $params): array
    {
        $result = [];

        foreach (array_chunk(explode('/', trim((string) $params, '/')), 2) as $pair) {
            if ($pair[0] !== '') {
                $result[$pair[0]] = $pair[1] ?? null;
            }
        }

        return $result;
    }

    /**
     * Answer 404, not 500, when the URL lacks a parameter or gives a non-number for an int.
     */
    private function ensureParametersMatch(ReflectionMethod $method, array $parameters): void
    {
        foreach ($method->getParameters() as $parameter) {
            $type = $parameter->getType();

            if (! $type instanceof ReflectionNamedType || ! $type->isBuiltin()) {
                // Untyped required parameters come from the URL; classes come from the container.
                abort_if($type === null && ! $parameter->isOptional() && ! isset($parameters[$parameter->getName()]), 404);

                continue;
            }

            $value = $parameters[$parameter->getName()] ?? null;

            abort_if($value === null && ! $parameter->isOptional(), 404);
            abort_if($value !== null && $type->getName() === 'int' && filter_var($value, FILTER_VALIDATE_INT) === false, 404);
        }
    }
}
