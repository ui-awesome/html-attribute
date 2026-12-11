<?php

declare(strict_types=1);

namespace UIAwesome\Html\Attribute;

use InvalidArgumentException;
use Stringable;
use UIAwesome\Html\Attribute\Values\{Decoding, ElementAttribute};
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `decoding` attribute.
 *
 * @mixin HasAttributes
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img#decoding
 */
trait HasDecoding
{
    /**
     * Sets the `decoding` attribute.
     *
     * Hints whether the browser decodes the image together with other content or separately.
     *
     * @param string|Stringable|UnitEnum|null $value Decoding hint token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `decoding` attribute.
     *
     * {@see Decoding} for predefined enum values.
     */
    public function decoding(string|Stringable|UnitEnum|null $value): static
    {
        Validator::oneOfEnum($value, Decoding::class, ElementAttribute::DECODING);

        return $this->addAttribute(ElementAttribute::DECODING, $value);
    }
}
