<?php

namespace CliOnly\Dedicated;

function start(Contract $c): string
{
    // error: CliOnlyCall "The method CliOnly\Dedicated\Contract::boot() only runs from the command line"
    return $c::boot();
}
