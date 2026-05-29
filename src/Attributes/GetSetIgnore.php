<?php

namespace Tbn\GetterTraitBundle\Attributes;

use Attribute;

/**
 * Marks a property so the generator skips it — no getter/setter/adder/remover
 * and no constructor initialisation. Use for transient (non-persisted) state
 * that should not gain a public accessor, e.g. an injected service or an
 * in-memory cache held on the entity.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class GetSetIgnore
{
}
