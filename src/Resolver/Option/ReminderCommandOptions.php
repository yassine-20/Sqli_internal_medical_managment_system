<?php

namespace App\Resolver\Option;

use Symfony\Component\OptionsResolver\OptionsResolver;

class ReminderCommandOptions
{
    private array $options;
    private const MY_REGEX = '/^(\d+)([dh])$/';
    private OptionsResolver $resolver;

    public function __construct(array $options)
    {
        $this->resolver = new OptionsResolver();
        $this->configureOptions();
        $this->options = $this->resolver->resolve($options);
    }

    private function configureOptions(): void
    {
        $this->resolver->setDefined(['interval']);
        $this->resolver->setAllowedValues('interval', function ($value) {
            // Match strings like "3d", "6h", etc.
            if (\preg_match(self::MY_REGEX, $value, $m)) {
                return (int) $m[1] > 0;
            }

            return false;
        });
    }

    public function getAmountAndUnit(): array
    {
        \preg_match(self::MY_REGEX, $this->options['interval'], $m);

        return [(int) $m[1], $m[2]]; // [amount, unit]
    }
}
