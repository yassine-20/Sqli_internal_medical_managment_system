<?php
namespace App\CustomOptionsResolver;

use Doctrine\DBAL\Driver\Mysqli\Exception\InvalidOption;
use Symfony\Component\Console\Exception\InvalidOptionException;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;

class ReminderCommandOptions
{
    private array $options;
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
            if (preg_match('/^(\d+)([dh])$/', $value, $m)) {
                return (int)$m[1] > 0; 
            }
            return false ;
        });
    }

    public function getInterval(): string
    {
        return $this->options['interval'];
    }

    public function getAmountAndUnit(): array
    {
        preg_match('/^(\d+)([dh])$/', $this->options['interval'], $m);
        return [(int)$m[1], $m[2]]; // [amount, unit]
    }
}
