<?php

declare(strict_types=1);

namespace UIAwesome\Html\Attribute\Global;

use InvalidArgumentException;
use Stringable;
use UIAwesome\Html\Attribute\Values\{GlobalAttribute, Language};
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `lang` attribute.
 *
 * @mixin HasAttributes
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/lang
 */
trait HasLang
{
    /**
     * Sets the `lang` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Language tag, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `lang` attribute.
     *
     * {@see Language} for predefined enum values.
     */
    public function lang(string|Stringable|UnitEnum|null $value): static
    {
        Validator::oneOfEnum($value, Language::class, GlobalAttribute::LANG);

        return $this->addAttribute(GlobalAttribute::LANG, $value);
    }
}
